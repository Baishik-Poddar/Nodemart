@extends('layouts.nodemart')

@section('title', 'Become a Seller')

@section('content')
    <h1 class="nm-page-title">Become a Seller</h1>
    <p class="nm-order-subtitle">Grow your electronics business on Nodemart. Submit your details to start onboarding.</p>

    <section class="nm-checkout-address">
        <form method="post" action="{{ route('store.vendor.apply.submit') }}" class="nm-checkout-form nm-seller-form-grid">
            @csrf
            <label>
                Name
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full name" required>
            </label>
            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Business email" required>
            </label>
            <label>
                Mobile
                <input type="text" name="mobile" value="{{ old('mobile') }}" placeholder="Mobile number" required>
            </label>
            <label>
                Password
                <input type="password" name="password" placeholder="Create password" required>
            </label>
            <label>
                Shop Name
                <input type="text" name="shop_name" value="{{ old('shop_name') }}" placeholder="Shop Name">
            </label>
            <label>
                Shop Contact
                <input type="text" name="shop_contact" value="{{ old('shop_contact') }}" placeholder="Shop Contact">
            </label>
            <label class="nm-seller-form-grid__full">
                Shop Address
                <input type="text" name="shop_address" value="{{ old('shop_address') }}" placeholder="Shop Address">
            </label>
            <label>
                GST Number
                <input type="text" name="gst_number" value="{{ old('gst_number') }}" placeholder="GST Number" required>
            </label>
            <label>
                PAN Number
                <input type="text" name="pan_number" value="{{ old('pan_number') }}" placeholder="PAN Number" required>
            </label>
            <button type="submit" class="nm-btn nm-btn--primary nm-seller-form-grid__full">Submit Application</button>
        </form>
    </section>
@endsection
