<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Mail\BookingConfirmationMail;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'event'])->latest()->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'event']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Only pending bookings can be approved.');
        }

        $event = $booking->event;

        if ($booking->tickets > $event->available_seats) {
            return back()->with('error', 'Not enough seats available to approve this booking.');
        }

        $booking->update(['status' => 'confirmed']);
        $event->increment('booked_seats', $booking->tickets);

        // Send confirmation email
        try {
            Mail::to($booking->user->email)->send(new BookingConfirmationMail($booking));
        } catch (\Exception $e) {
            // Email failed silently
        }

        return back()->with('success', 'Booking approved successfully.');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->status === 'confirmed') {
            $booking->event->decrement('booked_seats', $booking->tickets);
        }
        
        $booking->update(['status' => 'cancelled']);
        
        return back()->with('success', 'Booking cancelled.');
    }
}
