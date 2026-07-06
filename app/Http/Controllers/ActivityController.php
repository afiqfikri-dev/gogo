<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Review;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::query()
            ->withPublishedReviewStats()
            ->availableToBook()
            ->when($request->search, fn ($query, $search) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            }))
            ->when($request->location, fn ($query, $location) => $query->where('location', 'like', "%{$location}%"))
            ->when($request->category, fn ($query, $category) => $query->where('category', $category))
            ->with(['availableSchedules' => fn ($query) => $query->orderBy('scheduled_date')->orderBy('start_time')])
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('activities.index', [
            'activities' => $activities,
            'categories' => Activity::availableToBook()->select('category')->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function show(Activity $activity)
    {
        abort_unless($activity->status === 'active', 404);

        $activity = Activity::withPublishedReviewStats()
            ->with(['schedules' => fn ($query) => $query->orderBy('scheduled_date')->orderBy('start_time')])
            ->findOrFail($activity->id);

        return view('activities.show', [
            'activity' => $activity,
            'reviews' => Review::with('user')
                ->where('status', 'published')
                ->whereHas('booking.schedule', fn ($query) => $query->where('activity_id', $activity->id))
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function availability(Activity $activity)
    {
        abort_unless($activity->status === 'active', 404);

        return view('activities.availability', [
            'activity' => $activity,
            'schedules' => $activity->schedules()->availableToBook()->orderBy('scheduled_date')->orderBy('start_time')->get(),
        ]);
    }
}
