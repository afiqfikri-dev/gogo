<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivitySchedule;
use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use App\Models\Payment;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'bookingCount' => Booking::count(),
            'confirmedCount' => Booking::where('status', 'confirmed')->count(),
            'activityCount' => Activity::count(),
            'revenue' => Booking::where('status', 'confirmed')->sum('total_amount'),
            'activeUsers' => User::where('role', 'user')->count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'latestBookings' => Booking::with('user', 'schedule.activity')->latest()->take(8)->get(),
        ]);
    }

    public function activities(Request $request)
    {
        $search = $this->searchTerm($request);

        return view('admin.activities', [
            'activities' => Activity::withPublishedReviewStats()
                ->with(['schedules' => fn ($query) => $query->latest('scheduled_date')])
                ->withCount('schedules')
                ->when($search, fn ($query) => $this->filterActivities($query, $search))
                ->latest()
                ->get(),
            'search' => $search,
        ]);
    }

    public function storeActivity(Request $request)
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        unset($attributes['image_file']);
        if ($request->hasFile('image_file')) {
            $attributes['image_url'] = $this->storeActivityImage($request);
        }

        $attributes['slug'] = Str::slug($attributes['name']).'-'.Str::lower(Str::random(5));
        Activity::create($attributes);

        return back()->with('status', 'Activity package created.');
    }

    public function updateActivity(Request $request, Activity $activity)
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        unset($attributes['image_file']);
        if ($request->hasFile('image_file')) {
            $attributes['image_url'] = $this->storeActivityImage($request, $activity);
        }

        $activity->update($attributes);

        return back()->with('status', 'Activity updated.');
    }

    public function schedules()
    {
        return view('admin.schedules', [
            'activities' => Activity::orderBy('name')->get(),
            'schedules' => ActivitySchedule::with('activity')->latest('scheduled_date')->get(),
        ]);
    }

    public function storeSchedule(Request $request)
    {
        $attributes = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'scheduled_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['nullable'],
            'capacity' => ['required', 'integer', 'min:1'],
            'guide_name' => ['nullable', 'string', 'max:255'],
            'meeting_point' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:open,closed,completed'],
        ]);

        ActivitySchedule::create($attributes);

        return back()->with('status', 'Schedule added.');
    }

    public function updateSchedule(Request $request, ActivitySchedule $schedule)
    {
        $attributes = $request->validate([
            'scheduled_date' => ['sometimes', 'required', 'date'],
            'start_time' => ['sometimes', 'required'],
            'end_time' => ['nullable'],
            'capacity' => ['required', 'integer', 'min:'.$schedule->booked_count],
            'status' => ['required', 'in:open,closed,completed'],
            'guide_name' => ['nullable', 'string', 'max:255'],
            'meeting_point' => ['nullable', 'string', 'max:255'],
        ]);

        $schedule->update($attributes);

        return back()->with('status', 'Schedule updated.');
    }

    private function storeActivityImage(Request $request, ?Activity $activity = null): string
    {
        $directory = public_path('uploads/activities');
        File::ensureDirectoryExists($directory);

        if ($activity?->image_url && str_starts_with($activity->image_url, '/uploads/activities/')) {
            $currentPath = public_path(ltrim($activity->image_url, '/'));

            if (File::exists($currentPath)) {
                File::delete($currentPath);
            }
        }

        $file = $request->file('image_file');
        $filename = Str::slug($request->input('name', 'activity')).'-'.time().'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return '/uploads/activities/'.$filename;
    }

    public function bookings(Request $request)
    {
        $search = $this->searchTerm($request);

        return view('admin.bookings', [
            'bookings' => Booking::with('user', 'schedule.activity', 'payment', 'participants')
                ->when($search, fn ($query) => $this->filterBookings($query, $search))
                ->latest()
                ->get(),
            'search' => $search,
        ]);
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $attributes = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ]);

        DB::transaction(function () use ($booking, $attributes) {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $lockedBooking->status;
            $newStatus = $attributes['status'];

            if ($oldStatus !== 'confirmed' && $newStatus === 'confirmed') {
                $schedule = ActivitySchedule::whereKey($lockedBooking->activity_schedule_id)->lockForUpdate()->firstOrFail();
                if ($schedule->remainingSeats() < $lockedBooking->quantity) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'status' => 'This booking cannot be confirmed because the schedule has insufficient capacity.',
                    ]);
                }
                $schedule->increment('booked_count', $lockedBooking->quantity);
            }

            if ($oldStatus === 'confirmed' && in_array($newStatus, ['cancelled', 'pending'], true)) {
                ActivitySchedule::whereKey($lockedBooking->activity_schedule_id)->decrement('booked_count', $lockedBooking->quantity);
            }

            $lockedBooking->update(['status' => $newStatus]);
        });

        return back()->with('status', 'Booking status updated.');
    }

    public function users(Request $request)
    {
        $search = $this->searchTerm($request);

        return view('admin.users', [
            'users' => User::query()
                ->when($search, fn ($query) => $this->filterUsers($query, $search))
                ->orderBy('role')
                ->orderBy('name')
                ->get(),
            'roles' => ['user', 'admin', 'manager'],
            'search' => $search,
        ]);
    }

    public function updateUser(Request $request, User $user)
    {
        $attributes = $request->validate([
            'role' => ['required', 'in:user,admin,manager'],
        ]);

        $user->update($attributes);

        return back()->with('status', 'User role updated.');
    }

    public function toggleUserSuspension(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return back()->withErrors(['user' => 'You cannot suspend your own admin account.']);
        }

        $user->forceFill([
            'suspended_at' => $user->isSuspended() ? null : now(),
        ])->save();

        return back()->with('status', $user->isSuspended() ? 'User suspended.' : 'User restored.');
    }

    public function reports()
    {
        return view('admin.reports', [
            'statusCounts' => Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'activityTotals' => Activity::withCount('schedules')->withSum('schedules as capacity_total', 'capacity')->get(),
            'reviewCount' => Review::count(),
            'revenue' => Booking::where('status', 'confirmed')->sum('total_amount'),
            'paymentTotal' => Payment::where('status', 'paid')->sum('amount'),
        ]);
    }

    public function exportReports()
    {
        $statusCounts = Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $activityTotals = Activity::withCount('schedules')->withSum('schedules as capacity_total', 'capacity')->get();
        $reviewCount = Review::count();
        $revenue = Booking::where('status', 'confirmed')->sum('total_amount');
        $paymentTotal = Payment::where('status', 'paid')->sum('amount');

        return response()->streamDownload(function () use ($statusCounts, $activityTotals, $reviewCount, $revenue, $paymentTotal) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['GoGo Report Export']);
            fputcsv($handle, ['Generated At', now()->format('Y-m-d H:i:s')]);
            fputcsv($handle, []);
            fputcsv($handle, ['Metric', 'Value']);
            fputcsv($handle, ['Confirmed Revenue', $revenue]);
            fputcsv($handle, ['Paid Payments', $paymentTotal]);
            fputcsv($handle, ['Reviews', $reviewCount]);
            fputcsv($handle, []);
            fputcsv($handle, ['Booking Status', 'Total']);

            foreach ($statusCounts as $status => $total) {
                fputcsv($handle, [ucfirst($status), $total]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Activity', 'Schedules', 'Total Capacity']);

            foreach ($activityTotals as $activity) {
                fputcsv($handle, [
                    $activity->name,
                    $activity->schedules_count,
                    $activity->capacity_total ?? 0,
                ]);
            }

            fclose($handle);
        }, 'gogo-report-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function payments(Request $request)
    {
        $search = $this->searchTerm($request);

        return view('admin.payments', [
            'payments' => Payment::with('booking.user', 'booking.schedule.activity')
                ->when($search, fn ($query) => $this->filterPayments($query, $search))
                ->latest()
                ->get(),
            'paidTotal' => Payment::where('status', 'paid')->sum('amount'),
            'pendingTotal' => Payment::where('status', 'pending')->sum('amount'),
            'refundedTotal' => Payment::where('status', 'refunded')->sum('amount'),
            'search' => $search,
        ]);
    }

    public function refundPayment(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== 'paid') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'payment' => 'Only paid payments can be refunded.',
                ]);
            }

            $lockedBooking = Booking::whereKey($lockedPayment->booking_id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status === 'confirmed') {
                ActivitySchedule::whereKey($lockedBooking->activity_schedule_id)
                    ->lockForUpdate()
                    ->decrement('booked_count', $lockedBooking->quantity);
            }

            if ($lockedBooking->status !== 'completed') {
                $lockedBooking->update(['status' => 'cancelled']);
            }

            $lockedPayment->update(['status' => 'refunded']);

            UserNotification::create([
                'user_id' => $lockedBooking->user_id,
                'title' => 'Payment refunded',
                'message' => "Your payment for booking {$lockedBooking->reference_number} has been refunded.",
            ]);
        });

        return back()->with('status', 'Payment refunded successfully.');
    }

    public function settings()
    {
        return view('admin.settings', [
            'adminCount' => User::where('role', 'admin')->count(),
            'managerCount' => User::where('role', 'manager')->count(),
            'userCount' => User::where('role', 'user')->count(),
        ]);
    }

    private function searchTerm(Request $request): ?string
    {
        $search = trim((string) $request->query('search', ''));

        return $search === '' ? null : $search;
    }

    private function filterActivities($query, string $search): void
    {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhereHas('schedules', function ($query) use ($search) {
                    $query->where('scheduled_date', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('guide_name', 'like', "%{$search}%")
                        ->orWhere('meeting_point', 'like', "%{$search}%");
                });
        });
    }

    private function filterBookings($query, string $search): void
    {
        $query->where(function ($query) use ($search) {
            $query->where('reference_number', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                ->orWhere('special_request', 'like', "%{$search}%")
                ->orWhereHas('user', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                })
                ->orWhereHas('participants', function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                })
                ->orWhereHas('schedule', function ($query) use ($search) {
                    $query->where('scheduled_date', 'like', "%{$search}%")
                        ->orWhere('guide_name', 'like', "%{$search}%")
                        ->orWhere('meeting_point', 'like', "%{$search}%")
                        ->orWhereHas('activity', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('category', 'like', "%{$search}%")
                                ->orWhere('location', 'like', "%{$search}%");
                        });
                });
        });
    }

    private function filterUsers($query, string $search): void
    {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%")
                ->orWhere('role', 'like', "%{$search}%");
        });
    }

    private function filterPayments($query, string $search): void
    {
        $query->where(function ($query) use ($search) {
            $query->where('transaction_reference', 'like', "%{$search}%")
                ->orWhere('method', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%")
                ->orWhereHas('booking', function ($query) use ($search) {
                    $query->where('reference_number', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->orWhereHas('schedule.activity', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('category', 'like', "%{$search}%")
                                ->orWhere('location', 'like', "%{$search}%");
                        });
                });
        });
    }
}
