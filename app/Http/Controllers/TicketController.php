<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{

    public function download(Booking $booking)
    {
        // Ensure user owns the booking or is admin
        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $booking->load(['user', 'event']);

        $pdf = Pdf::loadView('tickets.pdf', compact('booking'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Ticket-'.$booking->booking_ref.'.pdf');
    }
}
