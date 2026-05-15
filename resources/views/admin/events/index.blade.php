@extends('layouts.admin')
@section('title', 'Manage Events')

@section('content')
<div class="card-dark p-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 style="font-weight:700;color:#fff;margin:0">All Events</h5>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-2"></i>Create Event
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark-custom">
            <thead>
                <tr>
                    <th>Event Details</th>
                    <th>Date & Time</th>
                    <th>Price</th>
                    <th>Availability</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:50px;height:50px;border-radius:10px;overflow:hidden;background:#2a2a45;display:flex;align-items:center;justify-content:center">
                                @if($event->image)
                                    <img src="{{ asset('storage/'.$event->image) }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <i class="bi bi-calendar-event text-muted"></i>
                                @endif
                            </div>
                            <div>
                                <div style="font-weight:600;color:#fff">{{ $event->title }}</div>
                                <div style="font-size:.75rem;color:var(--muted)">{{ $event->category }} | {{ $event->location }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:.9rem">{{ $event->date->format('M d, Y') }}</div>
                        <div style="font-size:.75rem;color:var(--muted)">{{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : 'N/A' }}</div>
                    </td>
                    <td style="font-weight:700;color:var(--primary)">
                        {{ $event->price == 0 ? 'FREE' : '₹'.number_format($event->price) }}
                    </td>
                    <td>
                        <div class="progress" style="height:6px;width:100px;background:#1e1e35;margin-bottom:.3rem">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($event->booked_seats / $event->capacity) * 100 }}%"></div>
                        </div>
                        <div style="font-size:.75rem;color:var(--muted)">{{ $event->booked_seats }}/{{ $event->capacity }}</div>
                    </td>
                    <td>
                        <span class="badge {{ $event->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}" style="font-size:.7rem;padding:.3rem .6rem">
                            {{ $event->is_active ? 'ACTIVE' : 'INACTIVE' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn-sm-edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-custom" style="border:none;padding:.35rem .6rem;border-radius:8px">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $events->links() }}
    </div>
</div>
@endsection
