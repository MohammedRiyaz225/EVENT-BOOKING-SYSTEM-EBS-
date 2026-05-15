<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Event $event)
    {
        // Check if user has a confirmed booking for this event
        $hasAttended = Booking::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->where('status', 'confirmed')
            ->exists();

        if (!$hasAttended) {
            return back()->with('error', 'You can only review events you have successfully booked.');
        }

        // Check if user already reviewed
        $alreadyReviewed = Review::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'You have already reviewed this event.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'event_id' => $event->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your review!');
    }
}
