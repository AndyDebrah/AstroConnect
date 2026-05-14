@extends('layouts.admin')

@section('title', 'Packages — AstroConnect Admin')
@section('page-title', 'Packages')

@section('topbar-actions')
    <a href="{{ route('admin.packages.create') }}" class="btn-primary btn-sm">+ New Package</a>
@endsection

@section('content')

    @if ($packages->isEmpty())
        <div class="empty-state">
            No packages yet. <a href="{{ route('admin.packages.create') }}">Create one</a>.
        </div>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Price (GHS)</th>
                        <th>Sales</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($packages as $package)
                        <tr>
                            <td class="td-muted">{{ $package->id }}</td>
                            <td>
                                <strong>{{ $package->name }}</strong>
                                @if ($package->description)
                                    <span class="td-sub">{{ Str::limit($package->description, 50) }}</span>
                                @endif
                            </td>
                            <td>{{ $package->duration }}</td>
                            <td>{{ number_format($package->price, 2) }}</td>
                            <td>{{ $package->purchases_count }}</td>
                            <td>
                                <span class="badge {{ $package->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $package->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="td-actions">
                                <a href="{{ route('admin.packages.edit', $package) }}" class="btn-action btn-edit">Edit</a>

                                <form action="{{ route('admin.packages.toggle', $package) }}" method="POST" class="inline-form">
                                    @csrf
                                    <button type="submit" class="btn-action {{ $package->is_active ? 'btn-warn' : 'btn-success' }}">
                                        {{ $package->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                @if ($package->purchases_count === 0)
                                    <form action="{{ route('admin.packages.destroy', $package) }}" method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Delete {{ addslashes($package->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-danger">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

@endsection
