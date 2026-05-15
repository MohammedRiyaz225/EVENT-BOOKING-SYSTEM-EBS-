@extends('layouts.app')
@section('title', 'Booking Confirmed')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card-dark p-5 text-center" style="border-radius:20px">
                <!-- Success Icon -->
                <div style="width:90px;height:90px;background:rgba(0,201,167,.15);border:2px solid rgba(0,201,167,.4);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem">
                    <i class="bi bi-check-lg" style="font-size:2.5rem;color:#00c9a7"></i>
                </div>

                <h2 style="font-size:1.8rem;font-weight:800;color:#fff;margin-bottom:.5rem">Booking Confirmed! 🎉</h2>
                <p style="color:#8888aa;margin-bottom:2rem">Your tickets have been booked successfully. A confirmation email has been sent.</p>

                <!-- Booking Details Card -->
                <div style="background:#1e1e35;border:1px solid #2a2a45;border-radius:16px;padding:1.5rem;margin-bottom:2rem;text-align:left">
                    <div style="font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#8888aa;margin-bottom:1rem">Booking Details</div>

                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #2a2a45">
                        <span style="color:#8888aa;font-size:.9rem">Booking Ref</span>
                        <span style="color:#6c63ff;font-weight:700;font-family:monospace;font-size:1rem">{{ $booking->booking_ref }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #2a2a45">
                        <span style="color:#8888aa;font-size:.9rem">Event</span>
                        <span style="color:#fff;font-weight:600;text-align:right;max-width:60%">{{ $booking->event->title }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #2a2a45">
                        <span style="color:#8888aa;font-size:.9rem">Date</span>
                        <span style="color:#fff;font-weight:600">{{ $booking->event->date->format('D, M d, Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #2a2a45">
                        <span style="color:#8888aa;font-size:.9rem">Location</span>
                        <span style="color:#fff;font-weight:600;text-align:right;max-width:60%">{{ $booking->event->location }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #2a2a45">
                        <span style="color:#8888aa;font-size:.9rem">Tickets</span>
                        <span style="color:#fff;font-weight:600">{{ $booking->tickets }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <span style="color:#8888aa;font-weight:700">Total Paid</span>
                        <span style="color:#6c63ff;font-weight:800;font-size:1.2rem">₹{{ number_format($booking->total_price) }}</span>
                    </div>
                </div>

                <!-- Realistic Pass Mockup -->
                <div class="mb-4 overflow-hidden rounded-4" style="border: 1px solid #2a2a45;">
                    <img src="{{ asset('images/ticket-mockup.png') }}" alt="Venue Pass" class="img-fluid w-100" style="object-fit: cover; height: 200px;">
                    <div class="p-2 bg-dark text-muted small">
                        <i class="bi bi-geo-alt-fill text-primary me-1"></i> Official Entrance Pass for {{ $booking->event->location }}
                    </div>
                </div>

                <!-- QR Code Section -->
                <div class="mb-4">
                    <div style="background:#fff;padding:1.5rem;border-radius:20px;display:inline-block;margin-bottom:.5rem;box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        @php
                            $qrData = "Ticket: " . $booking->booking_ref . "\nEvent: " . $booking->event->title . "\nVenue: " . $booking->event->location . "\nHolder: " . $booking->user->name;
                        @endphp
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($qrData) }}" alt="QR Code" style="width:180px;height:180px">
                    </div>
                    <div style="font-size:.9rem;color:#fff;font-weight:600">Scan at Venue Entrance</div>
                    <div class="text-muted small">Valid for {{ $booking->tickets }} person(s)</div>
                </div>

                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('bookings.download', $booking) }}" class="btn btn-outline-custom px-4">
                        <i class="bi bi-download me-2"></i>Download Ticket
                    </a>
                    <a href="{{ route('bookings.my') }}" class="btn btn-primary-custom px-4">
                        <i class="bi bi-ticket me-2"></i>My Bookings
                    </a>
                    <a href="{{ route('events.index') }}" class="btn btn-outline-custom px-4">
                        Browse More Events
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
