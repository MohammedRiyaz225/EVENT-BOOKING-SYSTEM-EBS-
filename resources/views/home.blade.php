@extends('layouts.app')

@section('title', 'Welcome to EventBook')

@push('styles')
<style>
    /* Hero Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }
    
    @keyframes pulse-glow {
        0% { box-shadow: 0 0 0 0 rgba(108, 99, 255, 0.4); }
        70% { box-shadow: 0 0 0 20px rgba(108, 99, 255, 0); }
        100% { box-shadow: 0 0 0 0 rgba(108, 99, 255, 0); }
    }

    .hero-section {
        position: relative;
        padding: 120px 0;
        background: radial-gradient(circle at center, rgba(108,99,255,0.15) 0%, rgba(13,13,26,1) 70%);
        overflow: hidden;
    }

    .hero-bg-shape {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        z-index: 0;
        opacity: 0.5;
    }

    .shape-1 {
        top: -10%; left: -10%;
        width: 400px; height: 400px;
        background: rgba(108, 99, 255, 0.3);
        animation: float 8s ease-in-out infinite;
    }

    .shape-2 {
        bottom: -10%; right: -10%;
        width: 500px; height: 500px;
        background: rgba(255, 101, 132, 0.2);
        animation: float 10s ease-in-out infinite reverse;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .animate-fade-up {
        animation: fadeInUp 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        opacity: 0;
    }

    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, #fff 0%, #c0c0dd 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-title span {
        background: linear-gradient(135deg, var(--primary), var(--accent));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: #8888aa;
        margin-bottom: 2.5rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-glow {
        animation: pulse-glow 2s infinite;
    }

    .glass-card {
        background: rgba(22, 22, 42, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 20px;
        padding: 2rem;
        transform: perspective(1000px) rotateY(-15deg);
        transition: transform 0.5s ease;
        box-shadow: -20px 20px 40px rgba(0,0,0,0.4);
    }
    
    .glass-card:hover {
        transform: perspective(1000px) rotateY(-5deg) translateY(-10px);
    }

    .featured-section {
        padding: 80px 0;
        position: relative;
        z-index: 1;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="hero-bg-shape shape-1"></div>
    <div class="hero-bg-shape shape-2"></div>
    
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto">
                <div class="badge badge-category animate-fade-up mb-3 border-0 px-3 py-2" style="background: rgba(108,99,255,0.15);">
                    <i class="bi bi-stars me-1"></i> The New Way to Experience Live Events
                </div>
                <h1 class="hero-title animate-fade-up delay-1">
                    Discover & Book <br> <span>Unforgettable</span> Experiences
                </h1>
                <p class="hero-subtitle animate-fade-up delay-2">
                    From electrifying concerts and tech summits to intimate workshops. Find your next favorite memory with EventBook.
                </p>
                <div class="animate-fade-up delay-3 d-flex justify-content-center gap-3">
                    <a href="{{ route('events.index') }}" class="btn btn-primary-custom btn-glow px-5 py-3 fs-5">
                        Explore All Events <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-outline-custom px-4 py-3 fs-5">
                        Join Now
                    </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Events Section -->
<section class="featured-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="section-title mb-2">Featured Events</h2>
                <p class="text-muted mb-0">Handpicked experiences you don't want to miss.</p>
            </div>
            <a href="{{ route('events.index') }}" class="text-primary text-decoration-none fw-bold hover-effect">
                View All <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($featuredEvents as $event)
                <div class="col-md-4">
                    <div class="card card-dark h-100 overflow-hidden border-0" style="background: #16162a;">
                        <!-- Mock Image Area -->
                        <div style="height: 200px; background: linear-gradient(135deg, #2a2a45, #1e1e35); position: relative; overflow: hidden;" class="d-flex align-items-center justify-content-center">
                            @if($event->category == 'Music' || $event->category == 'Club Events' || $event->category == 'Nightlife')
                                <i class="bi bi-music-note-beamed text-muted" style="font-size: 5rem; opacity: 0.2"></i>
                                <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: radial-gradient(circle, rgba(255,101,132,0.2) 0%, rgba(0,0,0,0) 70%);"></div>
                            @elseif($event->category == 'Technology' || $event->category == 'Business')
                                <i class="bi bi-cpu text-muted" style="font-size: 5rem; opacity: 0.2"></i>
                                <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: radial-gradient(circle, rgba(108,99,255,0.2) 0%, rgba(0,0,0,0) 70%);"></div>
                            @else
                                <i class="bi bi-calendar-star text-muted" style="font-size: 5rem; opacity: 0.2"></i>
                                <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: radial-gradient(circle, rgba(0,201,167,0.2) 0%, rgba(0,0,0,0) 70%);"></div>
                            @endif
                            
                            <div class="position-absolute top-0 end-0 p-3">
                                <span class="badge badge-category bg-dark bg-opacity-75 backdrop-blur">{{ $event->category }}</span>
                            </div>
                        </div>
                        
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title text-white fw-bold mb-0 text-truncate" style="max-width: 80%;" title="{{ $event->title }}">{{ $event->title }}</h5>
                                <span class="text-primary fw-bold">₹{{ number_format($event->price) }}</span>
                            </div>
                            
                            <div class="d-flex align-items-center text-muted small mb-3">
                                <i class="bi bi-calendar3 me-2"></i> {{ $event->date->format('M d, Y') }} &bull; {{ $event->time ? \Carbon\Carbon::parse($event->time)->format('h:i A') : 'TBA' }}
                            </div>
                            
                            <p class="card-text text-muted small flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $event->description }}
                            </p>
                            
                            <div class="mt-3 pt-3 border-top border-secondary border-opacity-25 d-flex justify-content-between align-items-center">
                                <div class="text-muted small text-truncate pe-2" style="max-width: 60%;">
                                    <i class="bi bi-geo-alt me-1"></i>{{ explode(',', $event->location)[0] }}
                                </div>
                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-outline-custom rounded-pill px-3">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-muted mb-3"><i class="bi bi-calendar-x fs-1"></i></div>
                    <h4 class="text-white">No upcoming events right now.</h4>
                    <p class="text-muted">Check back later for exciting new experiences!</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 my-5">
    <div class="container">
        <div class="card card-dark border-0 overflow-hidden rounded-4 text-center position-relative" style="background: linear-gradient(45deg, #16162a, #2a2a45);">
            <!-- Decorative circle -->
            <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: var(--primary); filter: blur(100px); opacity: 0.2; top: -50px; right: -50px;"></div>
            
            <div class="card-body p-5 position-relative z-index-1">
                <h2 class="text-white fw-bold mb-3">Ready for your next adventure?</h2>
                <p class="text-muted mb-4 fs-5 max-w-50 mx-auto">Browse our full catalog of over a dozen diverse events happening in your city.</p>
                <a href="{{ route('events.index') }}" class="btn btn-primary-custom btn-lg px-5 rounded-pill shadow-lg">
                    Browse All Events
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
