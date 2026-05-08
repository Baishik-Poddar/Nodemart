@extends('layouts.nodemart')

@section('title', 'Order #'.$order->id)

@section('content')
    @php
        $primaryItem = $order->items->first();
        $variantImage = $primaryItem?->product?->attributes?->firstWhere('id', $primaryItem->product_attribute_id)?->variant_image
            ?? $primaryItem?->product?->attributes?->first()?->variant_image;
        $productImage = !empty($variantImage)
            ? asset('front/images/products/' . $variantImage)
            : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22120%22 height=%22120%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%2210%22%3ENo image%3C/text%3E%3C/svg%3E';
        $isDelivered = strtolower((string) $order->order_status) === 'delivered';
    @endphp
    <nav class="nm-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.orders') }}">My Orders</a>
        <span aria-hidden="true">→</span>
        <span>Order #{{ $order->id }}</span>
    </nav>

    <h1 class="nm-page-title">Order #{{ $order->id }}</h1>

    <section class="nm-order-details-layout">
        <div class="nm-order-details-left">
            <article class="nm-order-item nm-order-item--hero">
                <div class="nm-order-hero__meta">
                    <h3>{{ $primaryItem?->product_name ?? ('Order #' . $order->id) }}</h3>
                    <p>{{ $primaryItem?->product_color ?: 'Default' }}</p>
                    <p class="nm-order-hero__seller">Order ID: #{{ $order->id }}</p>
                    <div class="nm-order-hero__price">₹{{ number_format((float) ($primaryItem?->product_price ?? $order->grand_total), 2) }}</div>
                </div>
                <img src="{{ $productImage }}" alt="{{ $primaryItem?->product_name ?? 'Product' }}" loading="lazy">
            </article>

            <article class="nm-order-item">
                <ul class="nm-order-timeline">
                    <li class="is-done">
                        <span class="nm-order-timeline__dot"></span>
                        <div>Order Confirmed, {{ $order->created_at->format('M d') }}</div>
                    </li>
                    <li class="{{ $isDelivered ? 'is-done' : '' }}">
                        <span class="nm-order-timeline__dot"></span>
                        <div>{{ $isDelivered ? 'Delivered' : ucfirst((string) $order->order_status) }}, {{ $order->updated_at->format('M d') }}</div>
                    </li>
                </ul>
                <a href="{{ route('store.orders.show', $order) }}" class="nm-order-updates-link">See All Updates</a>
            </article>

            <article class="nm-order-item">
                <h3>Items in this order</h3>
                @foreach($order->items as $item)
                    <div class="nm-order-line-item">
                        <span>{{ $item->product_name }} (Qty: {{ $item->product_qty }})</span>
                        <strong>₹{{ number_format((float) $item->product_price, 2) }}</strong>
                    </div>
                @endforeach
            </article>
        </div>

        <aside class="nm-order-details-right">
            <article class="nm-order-item">
                <h3>Delivery details</h3>
                <p>{{ $order->billing_name }}</p>
                <p>{{ $order->billing_address }}, {{ $order->billing_city }}</p>
                <p>{{ $order->billing_state }}, {{ $order->billing_country }} - {{ $order->billing_pincode }}</p>
                <p>{{ $order->billing_mobile }}</p>
            </article>

            <article class="nm-order-item">
                <h3>Price details</h3>
                <div class="nm-order-price-line">
                    <span>Listing price</span>
                    <span>₹{{ number_format((float) $order->grand_total, 2) }}</span>
                </div>
                <div class="nm-order-price-line">
                    <span>Selling price</span>
                    <span>₹{{ number_format((float) $order->grand_total, 2) }}</span>
                </div>
                <div class="nm-order-price-line">
                    <span>Payment method</span>
                    <span>{{ strtoupper((string) ($order->payment_method ?? 'online')) }}</span>
                </div>
                <div class="nm-order-price-line">
                    <span>Payment status</span>
                    <span>{{ ucfirst((string) $order->payment_status) }}</span>
                </div>
                <div class="nm-order-price-line nm-order-price-line--total">
                    <span>Total amount</span>
                    <span>₹{{ number_format((float) $order->grand_total, 2) }}</span>
                </div>
            </article>
        </aside>
    </section>

    @if($order->payment_method === 'online' && $order->payment_status !== 'paid')
        <form method="post" action="{{ route('store.orders.retry', $order) }}">
            @csrf
            <button type="submit" class="nm-btn nm-btn--warn">Retry Payment</button>
        </form>
    @endif
@endsection
