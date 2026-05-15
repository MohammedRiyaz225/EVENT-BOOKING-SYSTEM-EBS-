@extends('layouts.app')
@section('title', 'Browse Events')

@section('content')
<!-- Hero -->
<div style="background:linear-gradient(135deg,#1a1a35 0%,#0d0d1a 100%);padding:4rem 0 3rem;border-bottom:1px solid #2a2a45">
    <div class="container text-center">
        <h1 class="display-5 fw-800 mb-2" style="font-weight:800;background:linear-gradient(135deg,#fff,#c0c0dd);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">
            Discover Amazing Events
        </h1>
        <p style="color:#8888aa;font-size:1.1rem" class="mb-4">Find and book tickets for events happening near you</p>

        <form action="{{ route('events.index') }}" method="GET" class="row justify-content-center g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-dark" placeholder="🔍  Search events, locations..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select form-select-dark">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary-custom w-100">Search</button>
            </div>
            @if(request('search') || request('category'))
                <div class="col-md-1">
                    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary w-100">✕</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="container py-5">
    @if($events->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-calendar-x" style="font-size:4rem;color:#2a2a45"></i>
            <h3 class="mt-3" style="color:#8888aa">No events found</h3>
            <p style="color:#5a5a7a">Try a different search or check back soon.</p>
            <a href="{{ route('events.index') }}" class="btn btn-primary-custom mt-2">View All Events</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($events as $event)
            <div class="col-md-6 col-lg-4">
                <div class="card-dark h-100 d-flex flex-direction-column" style="overflow:hidden;border-radius:16px">
                    <!-- Image / Color Banner -->
                    <div style="height:160px;background:linear-gradient(135deg,#1e1e45,#2a2a5a);display:flex;align-items:center;justify-content:center;position:relative">
                        @if($event->image)
                            <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                        @else
                            @php $icons=['Technology'=>'bi-cpu','Music'=>'bi-music-note-beamed','Business'=>'bi-briefcase','Food & Culture'=>'bi-egg-fried','Health & Wellness'=>'bi-heart-pulse','Arts & Crafts'=>'bi-palette']; @endphp
                            <i class="bi {{ $icons[$event->category] ?? 'bi-calendar-event' }}" style="font-size:3.5rem;color:rgba(108,99,255,.5)"></i>
                        @endif
                        <span class="badge-category" style="position:absolute;top:12px;left:12px">{{ $event->category }}</span>
                        @if($event->available_seats <= 20 && $event->available_seats > 0)
                            <span style="position:absolute;top:12px;right:12px;background:rgba(255,101,132,.2);border:1px solid rgba(255,101,132,.4);color:#ff6584;border-radius:20px;font-size:.7rem;font-weight:700;padding:.25rem .6rem">
                                Only {{ $event->available_seats }} left!
                            </span>
                        @endif
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-700 mb-2" style="font-weight:700;color:#fff">{{ $event->title }}</h5>
                        <p style="color:#8888aa;font-size:.88rem" class="mb-3">{{ Str::limit($event->description, 90) }}</p>
                        <div class="mt-auto">
                            <div class="d-flex flex-column gap-1 mb-3">
                                <span style="color:#c0c0dd;font-size:.85rem"><i class="bi bi-calendar3 me-2" style="color:#6c63ff"></i>{{ $event->date->format('D, M d, Y') }}</span>
                                @if($event->time)
                                    <span style="color:#c0c0dd;font-size:.85rem"><i class="bi bi-clock me-2" style="color:#6c63ff"></i>{{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</span>
                                @endif
                                <span style="color:#c0c0dd;font-size:.85rem"><i class="bi bi-geo-alt me-2" style="color:#6c63ff"></i>{{ $event->location }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span style="font-size:1.3rem;font-weight:800;color:#6c63ff">
                                    {{ $event->price == 0 ? 'FREE' : '₹'.number_format($event->price) }}
                                </span>
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary-custom btn-sm">View Details →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $events->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
