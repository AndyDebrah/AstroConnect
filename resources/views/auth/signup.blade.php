@extends('layouts.app')

@section('title', 'Sign Up — AstroConnect')

@section('content')
    <h2 class="auth-title">Create Account</h2>
    <p class="auth-subtitle">Join AstroConnect and get online in seconds.</p>

    <form action="{{ route('signup') }}" method="POST" class="auth-form" novalidate>
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                value="{{ old('name') }}"
                placeholder="e.g. Kwame Mensah"
                autocomplete="name"
                required
            >
            @error('name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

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
                    placeholder="Minimum 6 characters"
                    autocomplete="new-password"
                    required
                >
                <button type="button" class="eye-toggle" data-target="password" aria-label="Show password">&#128065;</button>
            </div>
            @error('password')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-eye-wrap">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-input"
                    placeholder="Repeat your password"
                    autocomplete="new-password"
                    required
                >
                <button type="button" class="eye-toggle" data-target="password_confirmation" aria-label="Show password">&#128065;</button>
            </div>
        </div>

        <button type="submit" class="btn-primary btn-block">Create Account</button>
    </form>

    <p class="auth-switch">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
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
