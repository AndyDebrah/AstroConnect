@extends('layouts.admin')

@section('title', 'Admin Dashboard — AstroConnect')
@section('page-title', 'Dashboard')

@section('content')

    {{-- Stats grid --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-revenue">&#9654;</div>
            <div class="stat-body">
                <span class="stat-label">Total Revenue</span>
                <span class="stat-value">GHS {{ number_format($totalRevenue, 2) }}</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-today">&#9737;</div>
            <div class="stat-body">
                <span class="stat-label">Today</span>
                <span class="stat-value">GHS {{ number_format($revenueToday, 2) }}</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-week">&#9670;</div>
            <div class="stat-body">
                <span class="stat-label">This Week</span>
                <span class="stat-value">GHS {{ number_format($revenueThisWeek, 2) }}</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-month">&#9733;</div>
            <div class="stat-body">
                <span class="stat-label">This Month</span>
                <span class="stat-value">GHS {{ number_format($revenueThisMonth, 2) }}</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-users">&#9673;</div>
            <div class="stat-body">
                <span class="stat-label">Total Users</span>
                <span class="stat-value">{{ number_format($totalUsers) }}</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-active">&#9989;</div>
            <div class="stat-body">
                <span class="stat-label">Active Users</span>
                <span class="stat-value">{{ number_format($activeUsers) }}</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon stat-icon-sales">&#9636;</div>
            <div class="stat-body">
                <span class="stat-label">Total Sales</span>
                <span class="stat-value">{{ number_format($totalSales) }}</span>
            </div>
        </div>
    </div>

    {{-- Recent transactions --}}
    <div class="admin-section">
        <div class="admin-section-header">
            <h3 class="admin-section-title">Recent Transactions</h3>
            <a href="{{ route('admin.sales') }}" class="btn-secondary btn-sm">View All</a>
        </div>

        @if ($recentPurchases->isEmpty())
            <div class="empty-state">No transactions yet.</div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Package</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentPurchases as $p)
                            <tr>
                                <td class="td-muted">{{ $p->id }}</td>
                                <td>
                                    <strong>{{ $p->user->name }}</strong>
                                    <span class="td-sub">{{ $p->user->phone }}</span>
                                </td>
                                <td>{{ $p->package->name }}</td>
                                <td>GHS {{ number_format($p->amount, 2) }}</td>
                                <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                                <td class="td-muted">{{ $p->created_at->format('d M, g:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
