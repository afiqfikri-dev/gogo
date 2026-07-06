<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function create(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        return view('reviews.create', ['booking' => $booking->load('schedule.activity')]);
    }

    public function store(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_if($booking->review()->exists(), 409, 'This booking already has a review.');

        $attributes = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1200'],
        ]);

        $booking->review()->create([
            'user_id' => auth()->id(),
            'rating' => $attributes['rating'],
            'comment' => $attributes['comment'],
            'status' => 'published',
        ]);

        return redirect()->route('bookings.index')->with('status', 'Thank you. Your review has been published.');
    }
}
