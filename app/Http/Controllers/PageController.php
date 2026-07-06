<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Booking;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'featuredActivities' => Activity::withPublishedReviewStats()
                ->availableToBook()
                ->orderByDesc('published_reviews_avg_rating')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    public function dashboard()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isManager()) {
            return redirect()->route('manager.dashboard');
        }

        $bookings = Booking::with('schedule.activity', 'payment', 'review')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard', [
            'bookings' => $bookings,
            'upcomingBookings' => Booking::with('schedule.activity', 'payment')
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get(),
            'confirmedCount' => $bookings->where('status', 'confirmed')->count(),
            'pendingCount' => $bookings->where('status', 'pending')->count(),
            'unreadNotifications' => $user->notifications()->whereNull('read_at')->count(),
        ]);
    }
}
