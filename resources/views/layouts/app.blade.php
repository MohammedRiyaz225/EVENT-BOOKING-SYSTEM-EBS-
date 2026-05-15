<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EventBook – Browse and book tickets for the best events near you.">
    <title>@yield('title', 'EventBook') | EventBook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6c63ff;
            --primary-dark: #574fd6;
            --accent: #ff6584;
            --dark: #0d0d1a;
            --dark-card: #16162a;
            --dark-border: #2a2a45;
            --text-muted: #8888aa;
            --success: #00c9a7;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            color: #e0e0f0;
            min-height: 100vh;
        }
        /* Navbar */
        .navbar-dark-custom {
            background: rgba(13,13,26,0.95);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--dark-border);
            padding: 0.85rem 0;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .nav-link { color: #c0c0dd !important; font-weight: 500; transition: color 0.2s; }
        .nav-link:hover { color: var(--primary) !important; }
        .btn-nav-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff !important;
            border-radius: 8px;
            padding: 0.4rem 1.1rem;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-nav-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 15px rgba(108,99,255,0.4); }
        /* Cards */
        .card-dark {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 16px;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .card-dark:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(108,99,255,0.2); }
        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; color: #fff; font-weight: 600;
            padding: 0.6rem 1.5rem; border-radius: 10px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(108,99,255,0.4); color:#fff; }
        .btn-outline-custom {
            border: 1.5px solid var(--primary); color: var(--primary);
            background: transparent; font-weight: 600;
            padding: 0.6rem 1.5rem; border-radius: 10px;
            transition: all 0.2s;
        }
        .btn-outline-custom:hover { background: var(--primary); color: #fff; }
        /* Badge */
        .badge-category {
            background: rgba(108,99,255,0.2);
            color: var(--primary);
            border: 1px solid rgba(108,99,255,0.3);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.3rem 0.75rem;
        }
        /* Alert */
        .alert-success-custom {
            background: rgba(0,201,167,0.1); border: 1px solid rgba(0,201,167,0.3);
            color: var(--success); border-radius: 10px;
        }
        .alert-danger-custom {
            background: rgba(255,101,132,0.1); border: 1px solid rgba(255,101,132,0.3);
            color: var(--accent); border-radius: 10px;
        }
        /* Footer */
        footer {
            background: var(--dark-card);
            border-top: 1px solid var(--dark-border);
            color: var(--text-muted);
            padding: 2rem 0;
            margin-top: 5rem;
        }
        /* Form controls */
        .form-control-dark, .form-select-dark {
            background: #1e1e35 !important;
            border: 1px solid var(--dark-border) !important;
            color: #e0e0f0 !important;
            border-radius: 10px !important;
        }
        .form-control-dark:focus, .form-select-dark:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(108,99,255,0.2) !important;
        }
        .form-control-dark::placeholder { color: var(--text-muted) !important; }
        .form-label { color: #c0c0dd; font-weight: 500; }
        /* Stat card */
        .stat-card {
            background: var(--dark-card);
            border: 1px solid var(--dark-border);
            border-radius: 16px;
            padding: 1.5rem;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        /* Table */
        .table-dark-custom { color: #e0e0f0; }
        .table-dark-custom thead th {
            background: #1e1e35; color: var(--text-muted);
            border-color: var(--dark-border); font-size: 0.8rem;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .table-dark-custom tbody td { border-color: var(--dark-border); vertical-align: middle; }
        .table-dark-custom tbody tr:hover { background: rgba(108,99,255,0.06); }
        /* Section title */
        .section-title {
            font-size: 2rem; font-weight: 800;
            background: linear-gradient(135deg, #fff, #c0c0dd);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        /* Pagination */
        .page-link { background: var(--dark-card); border-color: var(--dark-border); color: #c0c0dd; }
        .page-link:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-ticket-perforated-fill me-2"></i>EventBook
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active text-primary' : '' }}" href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('events.*') ? 'active text-primary' : '' }}" href="{{ route('events.index') }}"><i class="bi bi-calendar-event me-1"></i>Events</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}"><i class="bi bi-person-circle me-1"></i>Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('bookings.my') }}"><i class="bi bi-ticket me-1"></i>My Bookings</a></li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Admin</a></li>
                    @endif
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link p-0"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn-nav-primary nav-link" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success-custom d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger-custom d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center">
    <p class="mb-0">&copy; {{ date('Y') }} <strong style="color:#6c63ff">EventBook</strong>. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
