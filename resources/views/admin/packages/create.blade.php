@extends('layouts.admin')

@section('title', 'New Package — AstroConnect Admin')
@section('page-title', 'New Package')

@section('topbar-actions')
    <a href="{{ route('admin.packages.index') }}" class="btn-secondary btn-sm">&larr; Back</a>
@endsection

@section('content')

    <div class="form-card">
        <form action="{{ route('admin.packages.store') }}" method="POST" novalidate>
            @csrf

            @include('admin.packages._form')

            <div class="form-actions">
                <button type="submit" class="btn-primary">Create Package</button>
                <a href="{{ route('admin.packages.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

@endsection
