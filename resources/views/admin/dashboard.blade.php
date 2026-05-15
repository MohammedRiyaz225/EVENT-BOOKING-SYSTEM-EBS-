@extends('layouts.admin')
@section('title', 'Admin Dashboard')

@section('content')
<div class="row g-4 mb-5">
    <div class="col-sm-6 col-xl">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-icon" style="background:rgba(108,99,255,.15);color:#6c63ff">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div class="text-end">
                    <div style="font-size:.8rem;color:var(--muted);font-weight:600">TOTAL EVENTS</div>
                    <div style="font-size:1.5rem;font-weight:800">{{ $stats['total_events'] }}</div>
                </div>
            </div>
            <div style="font-size:.75rem;color:var(--success)"><i class="bi bi-arrow-up-right me-1"></i> {{ $stats['upcoming_events'] }} Upcoming</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-icon" style="background:rgba(0,201,167,.15);color:#00c9a7">
                    <i class="bi bi-ticket"></i>
                </div>
                <div class="text-end">
                    <div style="font-size:.8rem;color:var(--muted);font-weight:600">TOTAL BOOKINGS</div>
                    <div style="font-size:1.5rem;font-weight:800">{{ $stats['total_bookings'] }}</div>
                </div>
            </div>
            <div style="font-size:.75rem;color:var(--success)"><i class="bi bi-check-circle me-1"></i> {{ $stats['confirmed_bookings'] }} Confirmed</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-icon" style="background:rgba(255,101,132,.15);color:#ff6584">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="text-end">
                    <div style="font-size:.8rem;color:var(--muted);font-weight:600">TOTAL REVENUE</div>
                    <div style="font-size:1.5rem;font-weight:800">₹{{ number_format($stats['total_revenue']) }}</div>
                </div>
            </div>
            <div style="font-size:.75rem;color:var(--muted)">Lifetime earnings</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:rgba(255,200,0,.15);color:#ffc800;width:40px;height:40px;font-size:1.1rem">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div style="font-size:.7rem;color:var(--muted);font-weight:600">PENDING</div>
            <div style="font-size:1.3rem;font-weight:800">{{ $stats['pending_bookings'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="stat-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="stat-icon" style="background:rgba(108,99,255,.15);color:#6c63ff;width:40px;height:40px;font-size:1.1rem">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div style="font-size:.7rem;color:var(--muted);font-weight:600">CUSTOMERS</div>
            <div style="font-size:1.3rem;font-weight:800">{{ $stats['total_users'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card-dark p-4">
            <h5 style="font-weight:700;color:#fff;margin-bottom:1.5rem">Booking Activity (Last 7 Days)</h5>
            <div style="height:300px">
                <canvas id="bookingsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-dark p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 style="font-weight:700;color:#fff;margin:0">Recent Bookings</h5>
                <a href="{{ route('admin.bookings.index') }}" style="color:var(--primary);text-decoration:none;font-size:.85rem;font-weight:600">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-dark-custom">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Event</th>
                            <th>Tickets</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                        <tr>
                            <td>
                                <div style="font-weight:600">{{ $booking->user->name }}</div>
                                <div style="font-size:.7rem;color:var(--muted)">{{ $booking->user->email }}</div>
                            </td>
                            <td>{{ Str::limit($booking->event->title, 25) }}</td>
                            <td>{{ $booking->tickets }}</td>
                            <td style="font-weight:700;color:var(--primary)">₹{{ number_format($booking->total_price) }}</td>
                            <td>
                                <span class="badge-{{ $booking->status }}">{{ strtoupper($booking->status) }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-dark p-4 h-100">
            <h5 style="font-weight:700;color:#fff;margin-bottom:1.5rem">Upcoming Events</h5>
            <div class="d-flex flex-column gap-3">
                @foreach($upcomingEvents as $event)
                <div class="d-flex align-items-center gap-3 p-2 rounded" style="background:rgba(255,255,255,.03)">
                    <div style="width:45px;height:45px;background:var(--primary);border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;font-weight:800;line-height:1">
                        <div style="font-size:.65rem">{{ $event->date->format('M') }}</div>
                        <div style="font-size:1.1rem">{{ $event->date->format('d') }}</div>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div style="font-weight:600;color:#fff;font-size:.9rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $event->title }}</div>
                        <div style="font-size:.75rem;color:var(--muted)">{{ $event->booked_seats }}/{{ $event->capacity }} booked</div>
                    </div>
                    <a href="{{ route('admin.events.edit', $event) }}" style="color:var(--muted)"><i class="bi bi-pencil-square"></i></a>
                </div>
                @endforeach
            </div>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary-custom w-100 mt-4">Create New Event</a>
        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('bookingsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($chartData)->pluck('day')) !!},
            datasets: [{
                label: 'Bookings',
                data: {!! json_encode(collect($chartData)->pluck('count')) !!},
                borderColor: '#6c63ff',
                backgroundColor: 'rgba(108, 99, 255, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#6c63ff',
                pointBorderColor: '#fff',
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#8888aa', stepSize: 1 }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#8888aa' }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
@endsection
