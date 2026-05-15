<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | @yield('title', 'Dashboard') – EventBook</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--primary:#6c63ff;--primary-dark:#574fd6;--accent:#ff6584;--dark:#0d0d1a;--dark-card:#16162a;--sidebar:#111125;--dark-border:#2a2a45;--muted:#8888aa;--success:#00c9a7}
        *{box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:var(--dark);color:#e0e0f0;margin:0;display:flex;min-height:100vh}
        #sidebar{width:250px;min-height:100vh;background:var(--sidebar);border-right:1px solid var(--dark-border);position:fixed;top:0;left:0;z-index:1000;display:flex;flex-direction:column}
        .sidebar-brand{padding:1.4rem 1.5rem 1rem;font-size:1.25rem;font-weight:800;background:linear-gradient(135deg,var(--primary),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;border-bottom:1px solid var(--dark-border)}
        .sidebar-label{color:var(--muted);font-size:.7rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:.5rem 1.5rem;margin-top:.5rem}
        .sidebar-link{display:flex;align-items:center;gap:.75rem;padding:.6rem 1.5rem;color:#9090b5;font-weight:500;text-decoration:none;font-size:.9rem;transition:all .2s;border-left:3px solid transparent}
        .sidebar-link:hover,.sidebar-link.active{color:#fff;background:rgba(108,99,255,.12);border-left-color:var(--primary)}
        .sidebar-link i{font-size:1rem;width:20px;text-align:center}
        #main{margin-left:250px;flex:1;display:flex;flex-direction:column;min-height:100vh}
        .topbar{background:rgba(13,13,26,.95);backdrop-filter:blur(16px);border-bottom:1px solid var(--dark-border);padding:.9rem 2rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
        .topbar-title{font-size:1.05rem;font-weight:700;margin:0}
        .admin-badge{background:rgba(108,99,255,.15);border:1px solid rgba(108,99,255,.3);border-radius:20px;padding:.3rem 1rem;font-size:.82rem;font-weight:600;color:var(--primary)}
        .content{padding:2rem;flex:1}
        .card-dark{background:var(--dark-card);border:1px solid var(--dark-border);border-radius:16px}
        .stat-card{background:var(--dark-card);border:1px solid var(--dark-border);border-radius:16px;padding:1.5rem;transition:transform .2s}
        .stat-card:hover{transform:translateY(-3px)}
        .stat-icon{width:50px;height:50px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.3rem}
        .btn-primary-custom{background:linear-gradient(135deg,var(--primary),var(--primary-dark));border:none;color:#fff;font-weight:600;padding:.5rem 1.2rem;border-radius:10px;transition:all .2s}
        .btn-primary-custom:hover{transform:translateY(-1px);box-shadow:0 4px 15px rgba(108,99,255,.4);color:#fff}
        .btn-danger-custom{background:rgba(255,101,132,.12);border:1px solid rgba(255,101,132,.35);color:var(--accent);font-weight:600;padding:.4rem .9rem;border-radius:8px;transition:all .2s}
        .btn-danger-custom:hover{background:var(--accent);color:#fff}
        .btn-sm-edit{background:rgba(108,99,255,.12);border:1px solid rgba(108,99,255,.3);color:var(--primary);font-weight:600;padding:.35rem .8rem;border-radius:8px;transition:all .2s;text-decoration:none;font-size:.82rem}
        .btn-sm-edit:hover{background:var(--primary);color:#fff}
        .table-dark-custom{color:#e0e0f0}
        .table-dark-custom thead th{background:#1e1e35;color:var(--muted);border-color:var(--dark-border);font-size:.75rem;text-transform:uppercase;letter-spacing:.06em}
        .table-dark-custom tbody td{border-color:var(--dark-border);vertical-align:middle}
        .table-dark-custom tbody tr:hover{background:rgba(108,99,255,.06)}
        .badge-confirmed{background:rgba(0,201,167,.15);color:var(--success);border:1px solid rgba(0,201,167,.3);border-radius:20px;padding:.2rem .6rem;font-size:.73rem;font-weight:600}
        .badge-cancelled{background:rgba(255,101,132,.15);color:var(--accent);border:1px solid rgba(255,101,132,.3);border-radius:20px;padding:.2rem .6rem;font-size:.73rem;font-weight:600}
        .badge-pending{background:rgba(255,200,0,.12);color:#ffc800;border:1px solid rgba(255,200,0,.3);border-radius:20px;padding:.2rem .6rem;font-size:.73rem;font-weight:600}
        .alert-success-custom{background:rgba(0,201,167,.1);border:1px solid rgba(0,201,167,.3);color:var(--success);border-radius:10px}
        .alert-danger-custom{background:rgba(255,101,132,.1);border:1px solid rgba(255,101,132,.3);color:var(--accent);border-radius:10px}
        .form-control-dark,.form-select-dark{background:#1e1e35!important;border:1px solid var(--dark-border)!important;color:#e0e0f0!important;border-radius:10px!important}
        .form-control-dark:focus,.form-select-dark:focus{border-color:var(--primary)!important;box-shadow:0 0 0 3px rgba(108,99,255,.2)!important}
        .form-control-dark::placeholder{color:var(--muted)!important}
        .form-label{color:#c0c0dd;font-weight:500}
        .page-link{background:var(--dark-card);border-color:var(--dark-border);color:#c0c0dd}
        .page-link:hover{background:var(--primary);border-color:var(--primary);color:#fff}
        .page-item.active .page-link{background:var(--primary);border-color:var(--primary)}
    </style>
    @stack('styles')
</head>
<body>
<div id="sidebar">
    <div class="sidebar-brand"><i class="bi bi-ticket-perforated-fill me-2"></i>EventBook Admin</div>
    <nav class="sidebar-nav py-2">
        <div class="sidebar-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <div class="sidebar-label">Manage</div>
        <a href="{{ route('admin.events.index') }}" class="sidebar-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}"><i class="bi bi-calendar-event"></i> Events</a>
        <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"><i class="bi bi-ticket"></i> Bookings</a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Users</a>
        <div class="sidebar-label">Account</div>
        <a href="{{ route('home') }}" class="sidebar-link"><i class="bi bi-globe"></i> View Site</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 text-start" style="background:transparent;cursor:pointer"><i class="bi bi-box-arrow-right"></i> Logout</button>
        </form>
    </nav>
</div>

<div id="main">
    <div class="topbar">
        <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
        <span class="admin-badge"><i class="bi bi-shield-check me-1"></i>{{ auth()->user()->name }}</span>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success-custom d-flex align-items-center gap-2 mb-4"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger-custom d-flex align-items-center gap-2 mb-4"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
