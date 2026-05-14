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
<body class="portal-body">

    {{-- Top Navigation --}}
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('user.dashboard') }}" class="navbar-brand">
                <span class="brand-icon">&#9732;</span>
                <span class="brand-name">AstroConnect</span>
            </a>

            <button class="navbar-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>

            <ul class="navbar-nav" id="navMenu">
                <li>
                    <a href="{{ route('user.dashboard') }}"
                       class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.subscriptions') }}"
                       class="nav-link {{ request()->routeIs('user.subscriptions') ? 'active' : '' }}">
                        My Packages
                    </a>
                </li>
                <li>
                    <a href="{{ route('user.history') }}"
                       class="nav-link {{ request()->routeIs('user.history') ? 'active' : '' }}">
                        History
                    </a>
                </li>
                <li class="nav-divider"></li>
                <li class="nav-user">
                    <span class="nav-username">{{ auth()->user()->name }}</span>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="nav-link nav-logout">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="flash-container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @if (session('error') || $errors->has('error'))
            <div class="alert alert-error">{{ session('error') ?? $errors->first('error') }}</div>
        @endif
        @if ($errors->any() && !$errors->has('error'))
            <div class="alert alert-error">
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Main Content --}}
    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="portal-footer">
        <p>&copy; {{ date('Y') }} AstroConnect. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById('navToggle').addEventListener('click', function () {
            document.getElementById('navMenu').classList.toggle('open');
        });
    </script>
    @stack('scripts')
</body>
</html>
