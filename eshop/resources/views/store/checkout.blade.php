@extends('layouts.nodemart')

@section('title', 'Checkout')

@section('content')
    <h1 class="nm-page-title">Checkout</h1>

    <div class="nm-cart-layout">
        <section class="nm-checkout-address">
            <h2>Delivery Address</h2>
            <form method="post" action="{{ route('store.add_address') }}" class="nm-checkout-form">
                @csrf
                <input type="text" name="billing_name" value="{{ old('billing_name', $user->name) }}" placeholder="Full name" required>
                <input type="email" name="billing_email" value="{{ old('billing_email', $user->email) }}" placeholder="Email" required>
                <input type="text" name="billing_mobile" value="{{ old('billing_mobile', $user->mobile) }}" placeholder="Mobile number" required>
                <textarea name="billing_address" placeholder="Address" required>{{ old('billing_address', $user->address) }}</textarea>
                <input type="text" name="billing_city" value="{{ old('billing_city', $user->city) }}" placeholder="City" required>
                <input type="text" name="billing_state" value="{{ old('billing_state', $user->state) }}" placeholder="State" required>
                <input type="text" name="billing_country" value="{{ old('billing_country', $user->country ?: 'India') }}" placeholder="Country" required>
                <input type="text" name="billing_pincode" value="{{ old('billing_pincode', $user->pincode) }}" placeholder="Pincode" required>
                <div class="nm-payment-methods">
                    <h3>Select Payment Method</h3>
                    <label>
                        <input type="radio" name="payment_method" value="online" {{ old('payment_method', 'online') === 'online' ? 'checked' : '' }}>
                        Online Payment (Razorpay)
                    </label>
                    <label>
                        <input type="radio" name="payment_method" value="cod" {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
                        Cash on Delivery
                    </label>
                    <label>
                        <input type="radio" name="payment_method" value="pay_later" {{ old('payment_method') === 'pay_later' ? 'checked' : '' }}>
                        Pay Later
                    </label>
                </div>
                <button type="submit" class="nm-btn nm-btn--primary">Place Order</button>
            </form>
        </section>

        <aside class="nm-cart-summary">
            <h3>Order Summary</h3>
            @foreach($cartItems as $item)
                <p>{{ $item->product?->name }} x {{ $item->quantity }}</p>
            @endforeach
            <p class="nm-cart-summary__total">Total: ₹{{ number_format((float) $summary['grand_total'], 2) }}</p>
        </aside>
    </div>
@endsection
