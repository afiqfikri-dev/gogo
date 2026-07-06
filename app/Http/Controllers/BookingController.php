<?php

namespace App\Http\Controllers;

use App\Models\ActivitySchedule;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        return view('bookings.index', [
            'bookings' => Booking::with('schedule.activity', 'payment', 'review')
                ->where('user_id', auth()->id())
                ->latest()
                ->get(),
        ]);
    }

    public function create(Request $request)
    {
        $schedule = ActivitySchedule::availableToBook()
            ->with(['activity' => fn ($query) => $query->withPublishedReviewStats()])
            ->findOrFail($request->integer('schedule'));

        return view('bookings.create', [
            'schedule' => $schedule,
            'quantity' => max(1, min($request->integer('quantity', 1), max(1, $schedule->remainingSeats()))),
        ]);
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'activity_schedule_id' => ['required', 'exists:activity_schedules,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'participant_names' => ['required', 'array', 'min:1'],
            'participant_names.*' => ['nullable', 'string', 'max:255'],
            'participant_phones' => ['nullable', 'array'],
            'participant_phones.*' => ['nullable', 'string', 'max:30'],
            'special_request' => ['nullable', 'string', 'max:1000'],
        ]);

        $participantNames = collect($attributes['participant_names'])->filter()->values();

        if ($participantNames->count() < $attributes['quantity']) {
            return back()->withErrors(['participant_names' => 'Please provide a participant name for each booked seat.'])->withInput();
        }

        $schedule = ActivitySchedule::availableToBook()
            ->with('activity')
            ->findOrFail($attributes['activity_schedule_id']);

        if ($schedule->remainingSeats() < $attributes['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough seats are available for this schedule.'])->withInput();
        }

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'activity_schedule_id' => $schedule->id,
            'reference_number' => 'GOGO-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
            'quantity' => $attributes['quantity'],
            'status' => 'pending',
            'total_amount' => $schedule->activity->price * $attributes['quantity'],
            'special_request' => $attributes['special_request'] ?? null,
        ]);

        foreach ($participantNames->take($attributes['quantity']) as $index => $name) {
            $booking->participants()->create([
                'name' => $name,
                'phone_number' => $attributes['participant_phones'][$index] ?? null,
            ]);
        }

        return redirect()->route('checkout.show', $booking)->with('status', 'Booking summary created. Complete simulated payment to confirm.');
    }

    public function checkout(Booking $booking)
    {
        $this->authorizeBookingOwner($booking);

        return view('bookings.checkout', [
            'booking' => $booking->load([
                'schedule.activity' => fn ($query) => $query->withPublishedReviewStats(),
                'participants',
                'payment',
            ]),
        ]);
    }

    public function pay(Request $request, Booking $booking)
    {
        $this->authorizeBookingOwner($booking);
        $request->validate(['method' => ['required', 'in:simulated_card,online_banking']]);

        DB::transaction(function () use ($booking, $request) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $schedule = ActivitySchedule::whereKey($lockedBooking->activity_schedule_id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== 'pending') {
                return;
            }

            if ($schedule->remainingSeats() < $lockedBooking->quantity) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'This schedule no longer has enough seats. Please choose another slot.',
                ]);
            }

            $schedule->increment('booked_count', $lockedBooking->quantity);
            $lockedBooking->update(['status' => 'confirmed']);

            Payment::updateOrCreate(
                ['booking_id' => $lockedBooking->id],
                [
                    'amount' => $lockedBooking->total_amount,
                    'method' => $request->method,
                    'transaction_reference' => 'SIM-'.Str::upper(Str::random(10)),
                    'status' => 'paid',
                    'paid_at' => now(),
                ]
            );

            UserNotification::create([
                'user_id' => $lockedBooking->user_id,
                'title' => 'Booking confirmed',
                'message' => "Your booking {$lockedBooking->reference_number} has been confirmed.",
            ]);
        });

        return redirect()->route('confirmation.show', $booking)->with('status', 'Payment simulated successfully. Your activity is confirmed.');
    }

    public function confirmation(Booking $booking)
    {
        $this->authorizeBookingOwner($booking);

        return view('bookings.confirmation', [
            'booking' => $booking->load('schedule.activity', 'participants', 'payment'),
        ]);
    }

    public function cancel(Booking $booking)
    {
        $this->authorizeBookingOwner($booking);

        DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedBooking->status, ['cancelled', 'completed'], true)) {
                return;
            }

            if ($lockedBooking->status === 'confirmed') {
                ActivitySchedule::whereKey($lockedBooking->activity_schedule_id)
                    ->decrement('booked_count', $lockedBooking->quantity);
            }

            $lockedBooking->update(['status' => 'cancelled']);
            $lockedBooking->payment?->update(['status' => 'refunded']);

            UserNotification::create([
                'user_id' => $lockedBooking->user_id,
                'title' => 'Booking cancelled',
                'message' => "Your booking {$lockedBooking->reference_number} has been cancelled.",
            ]);
        });

        return redirect()->route('bookings.index')->with('status', 'Booking cancelled and capacity restored.');
    }

    private function authorizeBookingOwner(Booking $booking): void
    {
        abort_unless($booking->user_id === auth()->id(), 403);
    }
}
