@extends('layouts.nodemart')

@section('title', 'Order #'.$order->id)

@section('content')
    <nav class="nm-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.orders') }}">My Orders</a>
        <span aria-hidden="true">→</span>
        <span>Order #{{ $order->id }}</span>
    </nav>

    <h1 class="nm-page-title">Order #{{ $order->id }}</h1>
    <p>Status: <strong>{{ $order->order_status }}</strong></p>
    <p>Payment status: <strong>{{ ucfirst($order->payment_status) }}</strong></p>
    <p>Total: ₹{{ number_format((float) $order->grand_total, 2) }}</p>

    <section class="nm-order-items">
        @foreach($order->items as $item)
            <article class="nm-order-item">
                <h3>{{ $item->product_name }}</h3>
                <p>Qty: {{ $item->product_qty }}</p>
                <p>Price: ₹{{ number_format((float) $item->product_price, 2) }}</p>
                <p>Item status: {{ $item->item_status }}</p>
            </article>
        @endforeach
    </section>

    @if($order->payment_status !== 'paid')
        <form method="post" action="{{ route('store.orders.retry', $order) }}">
            @csrf
            <button type="submit" class="nm-btn nm-btn--warn">Retry Payment</button>
        </form>
    @endif
@endsection
