@extends('layouts.user')

@section('title', 'Dashboard — AstroConnect')

@section('content')

    {{-- Active package banner --}}
    @if ($activePurchase)
        <div class="active-banner">
            <div class="active-banner-icon">&#9989;</div>
            <div class="active-banner-info">
                <strong>Active Package: {{ $activePurchase->package->name }}</strong>
                <span>Expires {{ $activePurchase->expires_at->diffForHumans() }}
                    &mdash; {{ $activePurchase->expires_at->format('d M Y, g:i A') }}</span>
            </div>
            <a href="{{ route('user.subscriptions') }}" class="active-banner-link">View all</a>
        </div>
    @endif

    {{-- Section heading --}}
    <div class="section-header">
        <h2 class="section-title">Available Packages</h2>
        <p class="section-sub">Pick a plan and get connected instantly.</p>
    </div>

    {{-- Package grid --}}
    @if ($packages->isEmpty())
        <div class="empty-state">
            <p>No packages are available right now. Please check back soon.</p>
        </div>
    @else
        <div class="packages-grid">
            @foreach ($packages as $package)
                <div class="package-card">
                    <div class="package-duration">{{ $package->duration }}</div>
                    <h3 class="package-name">{{ $package->name }}</h3>

                    @if ($package->description)
                        <p class="package-desc">{{ $package->description }}</p>
                    @endif

                    <div class="package-price">
                        <span class="price-currency">GHS</span>
                        <span class="price-amount">{{ number_format($package->price, 2) }}</span>
                    </div>

                    <form action="{{ route('purchase.initiate', $package) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-buy">Buy Now</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

@endsection
