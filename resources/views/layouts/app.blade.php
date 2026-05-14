<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AstroConnect WiFi')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body class="auth-body">

    <div class="auth-wrapper">
        <div class="auth-brand">
            <div class="brand-logo">
                <span class="brand-icon">&#9732;</span>
                <span class="brand-name">AstroConnect</span>
            </div>
            <p class="brand-tagline">Fast. Reliable. Connected.</p>
        </div>

        <div class="auth-card">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error') || $errors->has('error'))
                <div class="alert alert-error">{{ session('error') ?? $errors->first('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
