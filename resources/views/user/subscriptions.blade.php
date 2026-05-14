@extends('layouts.user')

@section('title', 'My Packages — AstroConnect')

@section('content')

    <div class="section-header">
        <h2 class="section-title">My Active Packages</h2>
        <a href="{{ route('user.dashboard') }}" class="btn-secondary">Buy More</a>
    </div>

    @if ($activePurchases->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">&#128246;</div>
            <p>You have no active packages.</p>
            <a href="{{ route('user.dashboard') }}" class="btn-primary" style="margin-top:1rem;">Browse Packages</a>
        </div>
    @else
        <div class="subscriptions-list">
            @foreach ($activePurchases as $purchase)
                <div class="subscription-card">
                    <div class="subscription-header">
                        <div>
                            <h3 class="subscription-name">{{ $purchase->package->name }}</h3>
                            <span class="subscription-duration">{{ $purchase->package->duration }}</span>
                        </div>
                        <span class="badge badge-active">Active</span>
                    </div>

                    <div class="subscription-meta">
                        <div class="meta-item">
                            <span class="meta-label">Amount Paid</span>
                            <span class="meta-value">GHS {{ number_format($purchase->amount, 2) }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Purchased</span>
                            <span class="meta-value">{{ $purchase->created_at->format('d M Y, g:i A') }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Expires</span>
                            <span class="meta-value">{{ $purchase->expires_at->format('d M Y, g:i A') }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Time Left</span>
                            <span class="meta-value meta-highlight">{{ $purchase->expires_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <div class="subscription-progress">
                        @php
                            $total   = $purchase->created_at->diffInSeconds($purchase->expires_at);
                            $elapsed = $purchase->created_at->diffInSeconds(now());
                            $pct     = $total > 0 ? max(0, min(100, round((1 - $elapsed / $total) * 100))) : 0;
                        @endphp
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="progress-label">{{ $pct }}% remaining</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
