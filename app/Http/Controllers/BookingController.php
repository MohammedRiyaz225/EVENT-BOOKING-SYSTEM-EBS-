<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use App\Mail\BookingConfirmationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tickets'  => 'required|integer|min:1|max:10',
        ]);

        $event = Event::findOrFail($request->event_id);

        if (!$event->isAvailable()) {
            return back()->with('error', 'Sorry, this event is no longer available for booking.');
        }

        if ($request->tickets > $event->available_seats) {
            return back()->with('error', "Only {$event->available_seats} seats left.");
        }

        $booking = Booking::create([
            'user_id'     => auth()->id(),
            'event_id'    => $event->id,
            'tickets'     => $request->tickets,
            'total_price' => $event->price * $request->tickets,
            'status'      => 'pending',
            'booking_ref' => Booking::generateRef(),
        ]);

        return redirect()->route('bookings.payment', $booking);
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id !== auth()->id() || $booking->status !== 'pending') {
            abort(403);
        }

        return view('bookings.payment', compact('booking'));
    }

    public function confirm(Request $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id() || $booking->status !== 'pending') {
            abort(403);
        }

        $request->validate([
            'payment_ref' => 'required|string|min:5|max:50',
        ]);

        $booking->update([
            'payment_ref' => $request->payment_ref,
            // Keep status as pending, but now it has a reference for admin to check
        ]);

        return view('bookings.success', compact('booking'));
    }

    public function myBookings()
    {
        $bookings = Booking::with('event')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('bookings.my-bookings', compact('bookings'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status === 'confirmed') {
            $booking->update(['status' => 'cancelled']);
            $booking->event->decrement('booked_seats', $booking->tickets);
        }

        return back()->with('success', 'Booking cancelled successfully.');
    }
}
