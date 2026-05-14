<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — AstroConnect')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body class="admin-body">

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">&#9732;</span>
            <span class="brand-name">AstroConnect</span>
            <span class="sidebar-badge">Admin</span>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="sidebar-icon">&#9638;</span> Dashboard
            </a>
            <a href="{{ route('admin.packages.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                <span class="sidebar-icon">&#9671;</span> Packages
            </a>
            <a href="{{ route('admin.sales') }}"
               class="sidebar-link {{ request()->routeIs('admin.sales*') ? 'active' : '' }}">
                <span class="sidebar-icon">&#9636;</span> Sales
            </a>
            <a href="{{ route('admin.users') }}"
               class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <span class="sidebar-icon">&#9673;</span> Users
            </a>
        </nav>

        <div class="sidebar-footer">
            <span class="sidebar-admin-name">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout">Logout</button>
            </form>
        </div>
    </aside>

    {{-- Mobile header --}}
    <header class="admin-mobile-header">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">&#9776;</button>
        <span class="brand-name">AstroConnect Admin</span>
    </header>

    {{-- Main area --}}
    <div class="admin-main">

        {{-- Page header --}}
        <div class="admin-topbar">
            <h1 class="admin-page-title">@yield('page-title', 'Dashboard')</h1>
            <div class="admin-topbar-actions">@yield('topbar-actions')</div>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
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

        {{-- Content --}}
        <div class="admin-content">
            @yield('content')
        </div>
    </div>

    {{-- Sidebar overlay for mobile --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script>
        const toggle   = document.getElementById('sidebarToggle');
        const sidebar  = document.getElementById('sidebar');
        const overlay  = document.getElementById('sidebarOverlay');

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('visible');
        });
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('visible');
        });
    </script>
    @stack('scripts')
</body>
</html>
