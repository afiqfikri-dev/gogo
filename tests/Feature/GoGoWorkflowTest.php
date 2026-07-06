<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivitySchedule;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoGoWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_reach_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'new@gogo.test',
            'phone_number' => '0123456789',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'new@gogo.test',
            'role' => 'user',
        ]);
    }

    public function test_user_cannot_access_admin_or_manager_area(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('manager.dashboard'))->assertForbidden();
    }

    public function test_admin_and_manager_have_separate_portals(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $manager = User::factory()->create(['role' => 'manager']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('manager.dashboard'))->assertForbidden();

        $this->actingAs($manager)->get(route('manager.dashboard'))->assertOk();
        $this->actingAs($manager)->get(route('admin.users'))->assertForbidden();
    }

    public function test_user_can_update_profile_details(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'name' => 'Old Name',
            'phone_number' => '0100000000',
        ]);

        $this->actingAs($user)->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Profile photo');

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Updated Traveler',
            'email' => $user->email,
            'phone_number' => '0111111111',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Traveler',
            'phone_number' => '0111111111',
        ]);
    }

    public function test_booking_payment_confirms_booking_and_updates_capacity(): void
    {
        [$customer, $schedule] = $this->customerAndSchedule(capacity: 3);

        $this->actingAs($customer);

        $bookingResponse = $this->post(route('bookings.store'), [
            'activity_schedule_id' => $schedule->id,
            'quantity' => 2,
            'participant_names' => ['Afiq', 'Friend'],
            'participant_phones' => ['012', '013'],
        ]);

        $booking = Booking::first();
        $bookingResponse->assertRedirect(route('checkout.show', $booking));

        $this->post(route('checkout.pay', $booking), [
            'method' => 'simulated_card',
        ])->assertRedirect(route('confirmation.show', $booking));

        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertSame(2, $schedule->fresh()->booked_count);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'status' => 'paid',
        ]);
    }

    public function test_customer_cannot_book_more_than_remaining_capacity(): void
    {
        [$customer, $schedule] = $this->customerAndSchedule(capacity: 1);

        $response = $this->actingAs($customer)->post(route('bookings.store'), [
            'activity_schedule_id' => $schedule->id,
            'quantity' => 2,
            'participant_names' => ['Afiq', 'Friend'],
        ]);

        $response->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_cancelling_confirmed_booking_restores_capacity(): void
    {
        [$customer, $schedule] = $this->customerAndSchedule(capacity: 4);
        $booking = Booking::create([
            'user_id' => $customer->id,
            'activity_schedule_id' => $schedule->id,
            'reference_number' => 'GOGO-TEST-01',
            'quantity' => 2,
            'status' => 'confirmed',
            'total_amount' => 200,
        ]);
        $schedule->update(['booked_count' => 2]);

        $this->actingAs($customer)->post(route('bookings.cancel', $booking))->assertRedirect(route('bookings.index'));

        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->assertSame(0, $schedule->fresh()->booked_count);
    }

    public function test_admin_can_refund_paid_payment_and_restore_capacity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$customer, $schedule] = $this->customerAndSchedule(capacity: 4);
        $booking = Booking::create([
            'user_id' => $customer->id,
            'activity_schedule_id' => $schedule->id,
            'reference_number' => 'GOGO-TEST-02',
            'quantity' => 2,
            'status' => 'confirmed',
            'total_amount' => 200,
        ]);
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => 200,
            'method' => 'simulated_card',
            'transaction_reference' => 'SIM-TESTREFUND',
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $schedule->update(['booked_count' => 2]);

        $this->actingAs($admin)
            ->patch(route('admin.payments.refund', $payment))
            ->assertRedirect();

        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->assertSame(0, $schedule->fresh()->booked_count);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $customer->id,
            'title' => 'Payment refunded',
        ]);
    }

    public function test_admin_can_create_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.activities.store'), [
            'name' => 'River Adventure',
            'category' => 'Rafting',
            'description' => 'Guided rafting package.',
            'location' => 'Gopeng',
            'price' => 150,
            'image_url' => 'https://example.com/river.jpg',
            'status' => 'active',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('activities', ['name' => 'River Adventure']);
    }

    private function customerAndSchedule(int $capacity): array
    {
        $customer = User::factory()->create(['role' => 'user']);
        $activity = Activity::create([
            'name' => 'Test Hiking',
            'slug' => 'test-hiking',
            'category' => 'Hiking',
            'description' => 'Test package.',
            'location' => 'Selangor',
            'price' => 100,
            'status' => 'active',
        ]);
        $schedule = ActivitySchedule::create([
            'activity_id' => $activity->id,
            'scheduled_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'capacity' => $capacity,
            'booked_count' => 0,
            'status' => 'open',
        ]);

        return [$customer, $schedule];
    }
}
