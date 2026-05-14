@extends('layouts.admin')

@section('title', 'Users — AstroConnect Admin')
@section('page-title', 'Users')

@section('content')

    {{-- Search --}}
    <div class="filter-bar">
        <form action="{{ route('admin.users') }}" method="GET" class="filter-form">
            <input
                type="text"
                name="search"
                class="form-input filter-input"
                value="{{ request('search') }}"
                placeholder="Search by name or phone&hellip;"
            >
            <button type="submit" class="btn-primary btn-sm">Search</button>
            @if (request('search'))
                <a href="{{ route('admin.users') }}" class="btn-secondary btn-sm">Clear</a>
            @endif
        </form>
    </div>

    @if ($users->isEmpty())
        <div class="empty-state">No users found.</div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Total Purchases</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="td-muted">{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->purchases_count }}</td>
                            <td class="td-muted">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span class="td-muted">{{ $users->total() }} users</span>
            @if ($users->hasPages())
                <div class="pagination-wrap">
                    {{ $users->links('vendor.pagination.simple') }}
                </div>
            @endif
        </div>
    @endif

@endsection
