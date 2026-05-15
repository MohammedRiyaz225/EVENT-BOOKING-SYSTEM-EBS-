<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'EventBook') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --primary: #6c63ff; --dark: #0d0d1a; --dark-card: #16162a; --dark-border: #2a2a45; }
        body { font-family: 'Inter', sans-serif; background: var(--dark); color: #e0e0f0; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-card { background: var(--dark-card); border: 1px solid var(--dark-border); border-radius: 20px; width: 100%; max-width: 450px; padding: 2.5rem; box-shadow: 0 10px 40px rgba(0,0,0,0.4); }
        .form-control-dark { background: #1e1e35 !important; border: 1px solid var(--dark-border) !important; color: #e0e0f0 !important; border-radius: 10px !important; padding: 0.7rem 1rem; }
        .form-control-dark:focus { border-color: var(--primary) !important; box-shadow: 0 0 0 3px rgba(108,99,255,0.2) !important; }
        .btn-primary-custom { background: linear-gradient(135deg, #6c63ff, #574fd6); border: none; color: #fff; font-weight: 600; padding: 0.75rem; border-radius: 10px; width: 100%; transition: all 0.2s; }
        .btn-primary-custom:hover { transform: translateY(-1px); box-shadow: 0 4px 15px rgba(108,99,255,0.4); }
        .auth-logo { font-size: 2rem; font-weight: 800; background: linear-gradient(135deg, #6c63ff, #ff6584); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none; display: block; text-align: center; margin-bottom: 2rem; }
        .form-label { font-weight: 500; color: #8888aa; margin-bottom: 0.5rem; }
        .text-link { color: #6c63ff; text-decoration: none; font-weight: 500; }
        .text-link:hover { text-decoration: underline; }
        .invalid-feedback { display: block; font-size: 0.75rem; color: #ff6584; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <div class="auth-card">
        <a href="/" class="auth-logo">EventBook</a>
        {{ $slot }}
    </div>
</body>
</html>
