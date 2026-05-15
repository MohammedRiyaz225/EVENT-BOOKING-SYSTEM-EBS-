@extends('layouts.app')
@section('title', $event->title)

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('events.index') }}" style="color:#6c63ff;text-decoration:none;font-weight:500">
            <i class="bi bi-arrow-left me-1"></i> Back to Events
        </a>
    </div>

    <div class="row g-5">
        <!-- Left: Event Details -->
        <div class="col-lg-8">
            <!-- Image Banner -->
            <div style="height:320px;background:linear-gradient(135deg,#1e1e45,#2a2a5a);border-radius:20px;overflow:hidden;display:flex;align-items:center;justify-content:center;margin-bottom:2rem;position:relative">
                @if($event->image)
                    <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}" style="width:100%;height:100%;object-fit:cover">
                @else
                    @php $icons=['Technology'=>'bi-cpu','Music'=>'bi-music-note-beamed','Business'=>'bi-briefcase','Food & Culture'=>'bi-egg-fried','Health & Wellness'=>'bi-heart-pulse','Arts & Crafts'=>'bi-palette']; @endphp
                    <i class="bi {{ $icons[$event->category] ?? 'bi-calendar-event' }}" style="font-size:6rem;color:rgba(108,99,255,.4)"></i>
                @endif
                <span class="badge-category" style="position:absolute;top:16px;left:16px;font-size:.85rem;padding:.4rem 1rem">{{ $event->category }}</span>
            </div>

            <h1 style="font-size:2rem;font-weight:800;color:#fff;margin-bottom:.75rem">{{ $event->title }}</h1>

            <div class="d-flex flex-wrap gap-3 mb-4">
                <span style="color:#c0c0dd;font-size:.92rem"><i class="bi bi-calendar3 me-2" style="color:#6c63ff"></i>{{ $event->date->format('D, M d, Y') }}</span>
                @if($event->time)
                    <span style="color:#c0c0dd;font-size:.92rem"><i class="bi bi-clock me-2" style="color:#6c63ff"></i>{{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</span>
                @endif
                <span style="color:#c0c0dd;font-size:.92rem"><i class="bi bi-geo-alt me-2" style="color:#6c63ff"></i>{{ $event->location }}</span>
            </div>

            <div class="card-dark p-4 mb-4">
                <h5 style="color:#fff;font-weight:700;margin-bottom:1rem"><i class="bi bi-info-circle me-2" style="color:#6c63ff"></i>About This Event</h5>
                <p style="color:#c0c0dd;line-height:1.8;margin:0">{{ $event->description }}</p>
            </div>

            <!-- Seat availability bar -->
            @php $pct = $event->capacity > 0 ? round(($event->booked_seats / $event->capacity) * 100) : 0; @endphp
            <div class="card-dark p-4">
                <h6 style="color:#8888aa;font-weight:600;margin-bottom:.75rem">AVAILABILITY</h6>
                <div style="background:#1e1e35;border-radius:10px;height:8px;overflow:hidden;margin-bottom:.5rem">
                    <div style="width:{{ $pct }}%;height:100%;background:{{ $pct > 80 ? '#ff6584' : '#6c63ff' }};border-radius:10px;transition:width .5s"></div>
                </div>
                <div class="d-flex justify-content-between">
                    <span style="color:#8888aa;font-size:.83rem">{{ $event->booked_seats }} booked</span>
                    <span style="color:#8888aa;font-size:.83rem">{{ $event->available_seats }} remaining of {{ $event->capacity }}</span>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mt-5 pt-4 border-top border-secondary border-opacity-25">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 style="color:#fff;font-weight:700;margin:0">Reviews ({{ $event->reviews->count() }})</h4>
                    @if($event->average_rating > 0)
                        <div class="d-flex align-items-center gap-2">
                            <span style="color:#fbc02d;font-weight:700">{{ number_format($event->average_rating, 1) }}</span>
                            <div style="color:#fbc02d">
                                @for($i=1; $i<=5; $i++)
                                    <i class="bi bi-star{{ $i <= round($event->average_rating) ? '-fill' : '' }}"></i>
                                @endfor
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Review Form -->
                @auth
                    @php
                        $canReview = \App\Models\Booking::where('user_id', auth()->id())
                            ->where('event_id', $event->id)
                            ->where('status', 'confirmed')
                            ->exists() && !\App\Models\Review::where('user_id', auth()->id())
                            ->where('event_id', $event->id)
                            ->exists();
                    @endphp

                    @if($canReview)
                        <div class="card-dark p-4 mb-5 border border-primary border-opacity-25">
                            <h5 style="color:#fff;font-weight:600;margin-bottom:1.2rem">Write a Review</h5>
                            <form action="{{ route('reviews.store', $event) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label text-muted small">Rating</label>
                                    <div class="rating-input d-flex gap-2">
                                        @for($i=1; $i<=5; $i++)
                                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="btn-check" required>
                                            <label class="btn btn-outline-secondary btn-sm rounded-circle px-2" for="star{{ $i }}">{{ $i }}</label>
                                        @endfor
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small">Your Experience</label>
                                    <textarea name="comment" class="form-control form-control-dark" rows="3" placeholder="Tell others what you liked..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary-custom px-4">Post Review</button>
                            </form>
                        </div>
                    @endif
                @endauth

                <!-- Reviews List -->
                <div class="d-flex flex-column gap-4">
                    @forelse($event->reviews as $review)
                        <div class="p-3 rounded-4" style="background:rgba(255,255,255,.03)">
                            <div class="d-flex justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px;height:32px;border-radius:50%;background:{{ $review->rating >= 4 ? '#00c9a7' : '#6c63ff' }};display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <div style="font-weight:600;color:#fff;font-size:.9rem">{{ $review->user->name }}</div>
                                </div>
                                <div style="color:#fbc02d;font-size:.8rem">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p style="color:#c0c0dd;font-size:.9rem;margin:0;line-height:1.6">{{ $review->comment }}</p>
                            <div style="font-size:.75rem;color:var(--muted);margin-top:8px">{{ $review->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-chat-dots fs-3 mb-2 d-block"></i>
                            <p>No reviews yet. Be the first to attend and review!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Booking Card -->
        <div class="col-lg-4">
            <div class="card-dark p-4" style="position:sticky;top:90px">
                <div class="text-center mb-4">
                    <div style="font-size:2.2rem;font-weight:800;color:#6c63ff">
                        {{ $event->price == 0 ? 'FREE' : '₹'.number_format($event->price) }}
                    </div>
                    <div style="color:#8888aa;font-size:.85rem">per ticket</div>
                </div>

                @if($event->isAvailable())
                    @auth
                        <form method="POST" action="{{ route('bookings.store') }}" id="bookingForm">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $event->id }}">

                            <div class="mb-3">
                                <label class="form-label">Number of Tickets</label>
                                <input type="number" name="tickets" id="ticketCount" class="form-control form-control-dark" min="1" max="{{ min(10, $event->available_seats) }}" value="1" required>
                            </div>

                            <div class="card-dark p-3 mb-4" style="background:#1e1e35">
                                <div class="d-flex justify-content-between mb-1">
                                    <span style="color:#8888aa;font-size:.88rem">Price per ticket</span>
                                    <span style="color:#c0c0dd;font-size:.88rem">₹{{ number_format($event->price) }}</span>
                                </div>
                                <div class="d-flex justify-content-between" style="border-top:1px solid #2a2a45;padding-top:.5rem;margin-top:.5rem">
                                    <span style="color:#fff;font-weight:700">Total</span>
                                    <span style="color:#6c63ff;font-weight:800;font-size:1.1rem" id="totalPrice">₹{{ number_format($event->price) }}</span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary-custom w-100 py-3" style="font-size:1rem">
                                <i class="bi bi-ticket-perforated me-2"></i>Book Now
                            </button>
                        </form>
                    @else
                        <div class="text-center">
                            <p style="color:#8888aa;margin-bottom:1rem">Please log in to book tickets</p>
                            <a href="{{ route('login') }}" class="btn btn-primary-custom w-100 py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login to Book
                            </a>
                        </div>
                    @endauth
                @else
                    <div class="text-center p-3" style="background:rgba(255,101,132,.1);border:1px solid rgba(255,101,132,.3);border-radius:12px">
                        <i class="bi bi-x-circle" style="font-size:2rem;color:#ff6584"></i>
                        <p style="color:#ff6584;margin:0.5rem 0 0;font-weight:600">
                            @if(!$event->is_active) Event Unavailable
                            @elseif($event->available_seats <= 0) Sold Out
                            @else Event Ended
                            @endif
                        </p>
                    </div>
                @endif

                <div class="mt-4 d-flex flex-column gap-2">
                    <div class="d-flex align-items-center gap-2" style="color:#8888aa;font-size:.83rem">
                        <i class="bi bi-shield-check" style="color:#00c9a7"></i> Instant confirmation
                    </div>
                    <div class="d-flex align-items-center gap-2" style="color:#8888aa;font-size:.83rem">
                        <i class="bi bi-envelope" style="color:#00c9a7"></i> Email receipt sent
                    </div>
                    <div class="d-flex align-items-center gap-2" style="color:#8888aa;font-size:.83rem">
                        <i class="bi bi-arrow-counterclockwise" style="color:#00c9a7"></i> Easy cancellation
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const price = {{ $event->price }};
    document.getElementById('ticketCount').addEventListener('input', function() {
        const total = price * (parseInt(this.value) || 1);
        document.getElementById('totalPrice').textContent = '₹' + total.toLocaleString('en-IN');
    });
</script>
@endpush
