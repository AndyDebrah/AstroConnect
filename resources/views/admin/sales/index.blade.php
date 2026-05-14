@extends('layouts.admin')

@section('title', 'Sales — AstroConnect Admin')
@section('page-title', 'Sales')

@section('topbar-actions')
    <a href="{{ route('admin.sales.export', request()->query()) }}" class="btn-secondary btn-sm">Export CSV</a>
@endsection

@section('content')

    {{-- Filters --}}
    <div class="filter-bar">
        <form action="{{ route('admin.sales') }}" method="GET" class="filter-form">
            <input
                type="text"
                name="search"
                class="form-input filter-input"
                value="{{ request('search') }}"
                placeholder="Search name or phone&hellip;"
            >
            <select name="status" class="form-input filter-select">
                <option value="">All Statuses</option>
                @foreach (['pending','completed','failed'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="from" class="form-input filter-date" value="{{ request('from') }}" title="From date">
            <input type="date" name="to"   class="form-input filter-date" value="{{ request('to') }}"   title="To date">
            <button type="submit" class="btn-primary btn-sm">Filter</button>
            @if (request()->hasAny(['search','status','from','to']))
                <a href="{{ route('admin.sales') }}" class="btn-secondary btn-sm">Clear</a>
            @endif
        </form>
    </div>

    @if ($purchases->isEmpty())
        <div class="empty-state">No transactions found.</div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Package</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Expires</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $p)
                        <tr>
                            <td class="td-muted">{{ $p->id }}</td>
                            <td>
                                <strong>{{ $p->user->name }}</strong>
                                <span class="td-sub">{{ $p->user->phone }}</span>
                            </td>
                            <td>
                                {{ $p->package->name }}
                                <span class="td-sub">{{ $p->package->duration }}</span>
                            </td>
                            <td>GHS {{ number_format($p->amount, 2) }}</td>
                            <td class="td-muted">{{ $p->payment_method ? ucfirst(str_replace('_', ' ', $p->payment_method)) : '—' }}</td>
                            <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                            <td class="td-muted">
                                {{ $p->created_at->format('d M Y') }}
                                <span class="td-sub">{{ $p->created_at->format('g:i A') }}</span>
                            </td>
                            <td class="td-muted">
                                @if ($p->expires_at)
                                    {{ $p->expires_at->format('d M Y') }}
                                    <span class="td-sub">{{ $p->expires_at->format('g:i A') }}</span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span class="td-muted">{{ $purchases->total() }} records</span>
            @if ($purchases->hasPages())
                <div class="pagination-wrap">
                    {{ $purchases->links('vendor.pagination.simple') }}
                </div>
            @endif
        </div>
    @endif

@endsection
