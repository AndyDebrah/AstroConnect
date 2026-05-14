@extends('layouts.admin')

@section('title', 'Edit Package — AstroConnect Admin')
@section('page-title', 'Edit Package')

@section('topbar-actions')
    <a href="{{ route('admin.packages.index') }}" class="btn-secondary btn-sm">&larr; Back</a>
@endsection

@section('content')

    <div class="form-card">
        <form action="{{ route('admin.packages.update', $package) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            @include('admin.packages._form', ['package' => $package])

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.packages.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

@endsection
