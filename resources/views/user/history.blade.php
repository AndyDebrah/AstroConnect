@extends('layouts.user')

@section('title', 'Purchase History — AstroConnect')

@section('content')

    <div class="section-header">
        <h2 class="section-title">Purchase History</h2>
        <a href="{{ route('user.dashboard') }}" class="btn-secondary">Buy Package</a>
    </div>

    @if ($purchases->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">&#128203;</div>
            <p>You haven't made any purchases yet.</p>
            <a href="{{ route('user.dashboard') }}" class="btn-primary" style="margin-top:1rem;">Browse Packages</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Package</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Expires</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td class="td-muted">{{ $purchase->id }}</td>
                            <td>
                                <strong>{{ $purchase->package->name }}</strong>
                                <span class="td-sub">{{ $purchase->package->duration }}</span>
                            </td>
                            <td>GHS {{ number_format($purchase->amount, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $purchase->status }}">
                                    {{ ucfirst($purchase->status) }}
                                </span>
                            </td>
                            <td class="td-muted">{{ $purchase->created_at->format('d M Y') }}<br>
                                <span class="td-sub">{{ $purchase->created_at->format('g:i A') }}</span>
                            </td>
                            <td class="td-muted">
                                @if ($purchase->expires_at)
                                    {{ $purchase->expires_at->format('d M Y') }}<br>
                                    <span class="td-sub">{{ $purchase->expires_at->format('g:i A') }}</span>
                                @else
                                    <span class="td-sub">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($purchases->hasPages())
            <div class="pagination-wrap">
                {{ $purchases->links('vendor.pagination.simple') }}
            </div>
        @endif
    @endif

@endsection
