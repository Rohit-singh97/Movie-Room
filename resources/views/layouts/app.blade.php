<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Movie Room')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0f0f1a; color: #e0e0e0; min-height: 100vh; }
        .navbar { background: #1a1a2e; padding: 14px 32px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #2a2a4a; }
        .navbar .brand { font-size: 1.4rem; font-weight: 700; color: #7c6af7; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .navbar .brand span { font-size: 1.5rem; }
        .container { max-width: 1100px; margin: 0 auto; padding: 32px 20px; }
        .btn { display: inline-block; padding: 10px 22px; border-radius: 8px; font-size: 0.95rem; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all 0.2s; }
        .btn-primary { background: #7c6af7; color: #fff; }
        .btn-primary:hover { background: #6357d0; }
        .btn-danger { background: #e74c3c; color: #fff; }
        .btn-danger:hover { background: #c0392b; }
        .btn-success { background: #27ae60; color: #fff; }
        .btn-success:hover { background: #219a52; }
        .btn-secondary { background: #2a2a4a; color: #ccc; }
        .btn-secondary:hover { background: #3a3a5a; }
        .card { background: #1a1a2e; border-radius: 12px; padding: 28px; border: 1px solid #2a2a4a; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; font-size: 0.9rem; color: #aaa; font-weight: 500; }
        .form-control { width: 100%; padding: 10px 14px; background: #0f0f1a; border: 1px solid #3a3a5a; border-radius: 8px; color: #e0e0e0; font-size: 1rem; outline: none; transition: border-color 0.2s; }
        .form-control:focus { border-color: #7c6af7; }
        .alert { padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-success { background: #1a3a2a; border: 1px solid #27ae60; color: #2ecc71; }
        .alert-danger { background: #3a1a1a; border: 1px solid #e74c3c; color: #e74c3c; }
        .alert-info { background: #1a2a3a; border: 1px solid #3498db; color: #5dade2; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
        .badge-warning { background: #d4ac0d22; color: #f1c40f; border: 1px solid #f1c40f55; }
        .badge-success { background: #1e8b4622; color: #2ecc71; border: 1px solid #2ecc7155; }
        .badge-danger { background: #e74c3c22; color: #e74c3c; border: 1px solid #e74c3c55; }
        h1, h2, h3 { font-weight: 700; }
        .text-muted { color: #888; font-size: 0.9rem; }
        .mt-1 { margin-top: 8px; } .mt-2 { margin-top: 16px; } .mt-3 { margin-top: 24px; }
        .mb-1 { margin-bottom: 8px; } .mb-2 { margin-bottom: 16px; } .mb-3 { margin-bottom: 24px; }
        .d-flex { display: flex; } .align-items-center { align-items: center; } .gap-2 { gap: 12px; } .gap-3 { gap: 20px; }
        .justify-between { justify-content: space-between; }
        .text-center { text-align: center; }
        .invalid-feedback { color: #e74c3c; font-size: 0.82rem; margin-top: 4px; display: block; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('home') }}" class="brand"><span>🎬</span> Movie Room</a>
    </nav>
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
