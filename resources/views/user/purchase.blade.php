@extends('layouts.user')

@section('title', 'Confirm Purchase — AstroConnect')

@section('content')

    <div class="purchase-wrap">
        <div class="purchase-card">

            <div class="purchase-header">
                <h2 class="purchase-title">Confirm Purchase</h2>
                <p class="purchase-sub">Review your order before paying.</p>
            </div>

            {{-- Order summary --}}
            <div class="order-summary">
                <div class="order-row">
                    <span class="order-label">Package</span>
                    <span class="order-value">{{ $purchase->package->name }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Duration</span>
                    <span class="order-value">{{ $purchase->package->duration }}</span>
                </div>
                @if ($purchase->package->description)
                    <div class="order-row">
                        <span class="order-label">Description</span>
                        <span class="order-value">{{ $purchase->package->description }}</span>
                    </div>
                @endif
                <div class="order-row order-total">
                    <span class="order-label">Total</span>
                    <span class="order-value order-price">GHS {{ number_format($purchase->amount, 2) }}</span>
                </div>
            </div>

            {{-- Payment form --}}
            <form action="{{ route('purchase.pay', $purchase) }}" method="POST" class="payment-form">
                @csrf

                <div class="form-group">
                    <label for="phone" class="form-label">Mobile Money Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                        value="{{ old('phone', auth()->user()->phone) }}"
                        placeholder="e.g. 0241234567"
                        required
                    >
                    <span class="form-hint">MTN, Vodafone or AirtelTigo number that will be charged.</span>
                    @error('phone')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="payment-info">
                    <span class="payment-info-icon">&#9432;</span>
                    You will receive a prompt on your phone to authorize the payment of
                    <strong>GHS {{ number_format($purchase->amount, 2) }}</strong>.
                </div>

                <div class="purchase-actions">
                    <button type="submit" class="btn-primary btn-block">
                        Pay GHS {{ number_format($purchase->amount, 2) }}
                    </button>
                </div>
            </form>

            {{-- Cancel --}}
            <form action="{{ route('purchase.cancel', $purchase) }}" method="POST" class="cancel-form">
                @csrf
                <button type="submit" class="btn-link">Cancel and go back</button>
            </form>

        </div>
    </div>

@endsection
