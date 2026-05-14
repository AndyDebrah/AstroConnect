@extends('layouts.app')

@section('title', 'Sign In — AstroConnect')

@section('content')
    <h2 class="auth-title">Welcome Back</h2>
    <p class="auth-subtitle">Sign in to access your WiFi packages.</p>

    <form action="{{ route('login') }}" method="POST" class="auth-form" novalidate>
        @csrf

        <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                class="form-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                value="{{ old('phone') }}"
                placeholder="e.g. 0241234567"
                autocomplete="tel"
                autofocus
                required
            >
            @error('phone')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <div class="input-eye-wrap">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="Your password"
                    autocomplete="current-password"
                    required
                >
                <button type="button" class="eye-toggle" data-target="password" aria-label="Show password">&#128065;</button>
            </div>
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-primary btn-block">Sign In</button>
    </form>

    <p class="auth-switch">
        Don't have an account? <a href="{{ route('signup') }}">Create one</a>
    </p>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.eye-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(this.dataset.target);
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
</script>
@endpush
