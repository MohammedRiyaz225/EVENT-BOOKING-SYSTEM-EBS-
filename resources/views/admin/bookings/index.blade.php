@extends('layouts.admin')
@section('title', 'Bookings Management')

@section('content')
<div class="card-dark p-4">
    <h5 style="font-weight:700;color:#fff;margin-bottom:1.5rem">Recent Bookings</h5>

    <div class="table-responsive">
        <table class="table table-dark-custom">
            <thead>
                <tr>
                    <th>Ref ID</th>
                    <th>Customer</th>
                    <th>Event</th>
                    <th>Tickets</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Booked At</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td style="font-family:monospace;font-weight:700;color:var(--primary)">{{ $booking->booking_ref }}</td>
                    <td>
                        <div style="font-weight:600;color:#fff">{{ $booking->user->name }}</div>
                        <div style="font-size:.75rem;color:var(--muted)">{{ $booking->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500;font-size:.9rem">{{ $booking->event->title }}</div>
                        <div style="font-size:.7rem;color:var(--muted)">{{ $booking->event->date->format('M d, Y') }}</div>
                    </td>
                    <td>{{ $booking->tickets }}</td>
                    <td style="font-weight:700;color:#fff">₹{{ number_format($booking->total_price) }}</td>
                    <td>
                        <span class="badge-{{ $booking->status }}">{{ strtoupper($booking->status) }}</span>
                        @if($booking->payment_ref)
                            <div style="font-size:.7rem;color:var(--muted);margin-top:4px">Ref: <span style="color:#fff">{{ $booking->payment_ref }}</span></div>
                        @endif
                    </td>
                    <td style="font-size:.8rem;color:var(--muted)">{{ $booking->created_at->format('M d, Y h:i A') }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            @if($booking->status === 'pending' && $booking->payment_ref)
                                <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary-custom" title="Approve Payment">
                                        <i class="bi bi-check-lg"></i> Approve
                                    </button>
                                </form>
                            @endif
                            <div class="dropdown">
                                <button class="btn btn-link text-muted p-0" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" style="background:var(--dark-card);border:1px solid var(--dark-border)">
                                    @if($booking->status !== 'cancelled')
                                    <li>
                                        <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                <i class="bi bi-x-circle"></i> Cancel Booking
                                            </button>
                                        </form>
                                    </li>
                                    @endif
                                    <li><hr class="dropdown-divider" style="border-color:var(--dark-border)"></li>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.bookings.show', $booking) }}"><i class="bi bi-eye"></i> View Details</a></li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
