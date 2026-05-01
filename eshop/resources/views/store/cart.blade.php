@extends('layouts.nodemart')

@section('title', 'Shopping Cart')

@section('content')
    {{-- Breadcrumb --}}
    <nav class="nm-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.home') }}"><i class="fas fa-home"></i></a>
        <span aria-hidden="true">→</span>
        <span>Shopping Cart</span>
    </nav>

    <h1 class="nm-page-title">Shopping Cart</h1>

    @guest
        <a href="{{ route('mylogin') }}" class="nm-signin-btn">
            <i class="fab fa-google" aria-hidden="true"></i>&nbsp; Sign in
        </a>
    @endguest

    @if($cartItems->isEmpty())
        <div class="nm-empty" style="margin-top: 2rem;">
            <i class="fas fa-shopping-cart" style="font-size:2rem;margin-bottom:.75rem;display:block;"></i>
            Your cart is empty. <a href="{{ route('store.search') }}" style="color:var(--nm-teal);">Browse products</a> and add items.
        </div>
    @else
        {{-- Free shipping notice --}}
        <div class="nm-shipping-alert">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            You are now eligible for <strong>Free Shipping!</strong>
        </div>

        <div class="nm-cart-layout">
            {{-- Product table --}}
            <section class="nm-cart-items-section">
                <table class="nm-cart-table">
                    <thead>
                        <tr>
                            <th>IMAGE</th>
                            <th>PRODUCT NAME</th>
                            <th>MODEL</th>
                            <th>QUANTITY</th>
                            <th>UNIT PRICE</th>
                            <th>TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            @php
                                $price    = (float) ($item->attribute?->selling_price ?? 0);
                                $imgUrl   = !empty($item->attribute?->variant_image)
                                    ? asset('front/images/products/' . $item->attribute->variant_image)
                                    : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2280%22 height=%2280%22%3E%3Crect fill=%22%23e5e7eb%22 width=%2280%22 height=%2280%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%228%22%3ENo image%3C/text%3E%3C/svg%3E';
                                $variant  = $item->attribute?->variant_name ?: ($item->attribute?->color ?: 'Default');
                            @endphp
                            <tr class="nm-cart-row">
                                <td class="nm-cart-td-img">
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $item->product?->name ?? 'Product' }}"
                                         width="80" height="80"
                                         onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2280%22 height=%2280%22%3E%3Crect fill=%22%23e5e7eb%22 width=%2280%22 height=%2280%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%228%22%3ENo image%3C/text%3E%3C/svg%3E';">
                                </td>
                                <td class="nm-cart-td-name">
                                    <a href="{{ route('store.product', $item->product) }}" class="nm-cart-product-link">
                                        {{ $item->product?->name ?? 'Product' }}
                                    </a>
                                </td>
                                <td class="nm-cart-td-model">{{ $variant }}</td>
                                <td class="nm-cart-td-qty">
                                    <div class="nm-qty-wrap">
                                        <form method="post" action="{{ route('store.cart.update', $item) }}" class="nm-qty-form">
                                            @csrf
                                            @method('PATCH')
                                            <div class="nm-qty-control">
                                                <input type="number" name="quantity" min="1" max="10"
                                                       value="{{ $item->quantity }}" class="nm-qty-input"
                                                       aria-label="Quantity">
                                                <button type="submit" class="nm-qty-btn nm-qty-btn--refresh"
                                                        title="Update quantity" aria-label="Update quantity">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            </div>
                                        </form>
                                        <form method="post" action="{{ route('store.cart.remove', $item) }}" class="nm-qty-remove-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nm-qty-btn nm-qty-btn--remove"
                                                    title="Remove item" aria-label="Remove item">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="nm-cart-td-price">₹{{ number_format($price, 2) }}</td>
                                <td class="nm-cart-td-total">₹{{ number_format($price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            {{-- Summary sidebar --}}
            <aside class="nm-cart-next">
                <h3 class="nm-cart-next__title">What would you like to do next?</h3>
                <div class="nm-cart-next__body">
                    <div class="nm-cart-next__row">
                        <span>Sub-Total:</span>
                        <span>₹{{ number_format((float) $summary['subtotal'], 2) }}</span>
                    </div>
                    <div class="nm-cart-next__row nm-cart-next__row--total">
                        <span>Total:</span>
                        <span>₹{{ number_format((float) $summary['grand_total'], 2) }}</span>
                    </div>
                </div>
                <div class="nm-cart-next__actions">
                    <a href="{{ route('store.home') }}" class="nm-cart-action-btn nm-cart-action-btn--continue">
                        CONTINUE SHOPPING
                    </a>
                    <a href="{{ route('store.checkout') }}" class="nm-cart-action-btn nm-cart-action-btn--checkout">
                        CHECKOUT
                    </a>
                </div>
            </aside>
        </div>{{-- /.nm-cart-layout --}}
    @endif
@endsection
