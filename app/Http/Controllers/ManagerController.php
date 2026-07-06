<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivitySchedule;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ManagerController extends Controller
{
    public function dashboard()
    {
        return view('manager.dashboard', [
            'activityCount' => Activity::count(),
            'activeBookings' => Booking::whereIn('status', ['pending', 'confirmed'])->count(),
            'pendingBookings' => Booking::where('status', 'pending')->count(),
            'revenue' => Payment::where('status', 'paid')->sum('amount'),
            'pendingActivities' => Activity::where('status', 'inactive')->latest()->take(3)->get(),
            'latestBookings' => Booking::with('user', 'schedule.activity')->latest()->take(8)->get(),
            'pulseSchedules' => ActivitySchedule::with('activity')->orderByDesc('booked_count')->take(4)->get(),
            'alerts' => $this->alerts(),
        ]);
    }

    public function activities(Request $request)
    {
        $search = $this->searchTerm($request);

        return view('manager.activities', [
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

        return view('manager.bookings', [
            'bookings' => Booking::with('user', 'schedule.activity', 'payment', 'participants')
                ->when($search, fn ($query) => $this->filterBookings($query, $search))
                ->latest()
                ->get(),
            'search' => $search,
        ]);
    }

    public function reports()
    {
        return view('manager.reports', [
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

            fputcsv($handle, ['GoGo Manager Report Export']);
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
        }, 'gogo-manager-report-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function staffing()
    {
        return view('manager.staffing', [
            'schedules' => ActivitySchedule::with('activity')->orderBy('scheduled_date')->get(),
            'managers' => User::where('role', 'manager')->orderBy('name')->get(),
        ]);
    }

    public function settings()
    {
        return view('manager.settings', [
            'openSchedules' => ActivitySchedule::where('status', 'open')->count(),
            'closedSchedules' => ActivitySchedule::where('status', 'closed')->count(),
            'completedSchedules' => ActivitySchedule::where('status', 'completed')->count(),
        ]);
    }

    private function alerts(): array
    {
        return [
            ['type' => 'Weather Alert', 'title' => 'High Winds at Base Camp', 'body' => 'Review exposed hiking schedules before departure.'],
            ['type' => 'Logistics', 'title' => 'Capacity Reaching Limit', 'body' => 'One or more schedules are above 80% booked capacity.'],
            ['type' => 'Staffing', 'title' => 'Guide Assignment Check', 'body' => 'Confirm guide names and meeting points for upcoming trips.'],
        ];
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
                ->orWhereHas('payment', function ($query) use ($search) {
                    $query->where('transaction_reference', 'like', "%{$search}%")
                        ->orWhere('method', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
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
}
