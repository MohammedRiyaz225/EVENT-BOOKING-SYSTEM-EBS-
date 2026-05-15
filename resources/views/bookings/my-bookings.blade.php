@extends('layouts.app')
@section('title', 'My Bookings')

@push('styles')
    <style>
        .event-title-hover:hover {
            color: var(--primary) !important;
        }
    </style>
@endpush

@section('content')
    <div class="container py-5">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 style="font-size:1.8rem;font-weight:800;color:#fff;margin:0">
                <i class="bi bi-ticket-perforated me-2" style="color:#6c63ff"></i>My Bookings
            </h1>
            <a href="{{ route('events.index') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus me-1"></i>Book More
            </a>
        </div>

        @if($bookings->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-ticket" style="font-size:4rem;color:#2a2a45"></i>
                <h4 class="mt-3" style="color:#8888aa">No bookings yet</h4>
                <p style="color:#5a5a7a">Start exploring events and book your first ticket!</p>
                <a href="{{ route('events.index') }}" class="btn btn-primary-custom mt-2">Browse Events</a>
            </div>
        @else
            <div class="row g-4">
                @foreach($bookings as $booking)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-dark h-100 p-4" style="border-radius:16px;position:relative;overflow:hidden">
                            <!-- Status ribbon -->
                            <div style="position:absolute;top:0;right:0;padding:.3rem .9rem;font-size:.72rem;font-weight:700;border-radius:0 0 0 12px;
                                    background:{{ $booking->status === 'confirmed' ? 'rgba(0,201,167,.2)' : 'rgba(255,101,132,.2)' }};
                                    color:{{ $booking->status === 'confirmed' ? '#00c9a7' : '#ff6584' }}">
                                {{ strtoupper($booking->status) }}
                            </div>

                            <div
                                style="font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#8888aa;margin-bottom:.75rem">
                                {{ $booking->booking_ref }}
                            </div>

                            <a href="{{ route('events.show', $booking->event->id) }}" style="text-decoration:none">
                                <h5 style="font-weight:700;color:#fff;margin-bottom:.75rem;transition:color .2s"
                                    class="event-title-hover">{{ $booking->event->title }}</h5>
                            </a>

                            <div class="d-flex flex-column gap-1 mb-4">
                                <span style="color:#c0c0dd;font-size:.85rem"><i class="bi bi-calendar3 me-2"
                                        style="color:#6c63ff"></i>{{ $booking->event->date->format('D, M d, Y') }}</span>
                                <span style="color:#c0c0dd;font-size:.85rem"><i class="bi bi-geo-alt me-2"
                                        style="color:#6c63ff"></i>{{ $booking->event->location }}</span>
                                <span style="color:#c0c0dd;font-size:.85rem"><i class="bi bi-ticket me-2"
                                        style="color:#6c63ff"></i>{{ $booking->tickets }} ticket(s)</span>
                            </div>

                            <div class="d-flex align-items-center justify-content-between">
                                <span
                                    style="font-size:1.2rem;font-weight:800;color:#6c63ff">₹{{ number_format($booking->total_price) }}</span>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('bookings.download', $booking) }}" class="btn btn-sm"
                                        style="background:rgba(108,99,255,0.15);color:#6c63ff;padding:.3rem .5rem;border-radius:6px"
                                        title="Download Ticket">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm" style="background:#fff;padding:.3rem;border-radius:6px"
                                        data-bs-toggle="modal" data-bs-target="#qrModal{{ $booking->id }}" title="Show QR">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=30x30&data={{ $booking->booking_ref }}"
                                            style="width:24px;height:24px">
                                    </button>

                                    @if($booking->status === 'confirmed' && $booking->event->date->isFuture())
                                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                                            onsubmit="return confirm('Cancel this booking?')">
                                            @csrf
                                            <button type="submit"
                                                style="background:rgba(255,101,132,.12);border:1px solid rgba(255,101,132,.3);color:#ff6584;font-size:.8rem;font-weight:600;padding:.3rem .8rem;border-radius:8px;cursor:pointer;transition:all .2s">
                                                <i class="bi bi-x me-1"></i>Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <!-- QR Modal -->
                            <div class="modal fade" id="qrModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-sm modal-dialog-centered">
                                    <div class="modal-content border-0" style="background:var(--dark-card);border-radius:20px">
                                        <div class="modal-body text-center p-4">
                                            <h6 style="color:#fff;margin-bottom:1.5rem">Ticket QR Code</h6>
                                            <div
                                                style="background:#fff;padding:1rem;border-radius:12px;display:inline-block;margin-bottom:1rem">
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $booking->booking_ref }}"
                                                    style="width:180px;height:180px">
                                            </div>
                                            <div
                                                style="font-family:monospace;font-weight:700;color:var(--primary);margin-bottom:1.5rem">
                                                {{ $booking->booking_ref }}</div>
                                            <button type="button" class="btn btn-primary-custom w-100"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div style="font-size:.75rem;color:#5a5a7a;margin-top:.75rem">
                                Booked on {{ $booking->created_at->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection