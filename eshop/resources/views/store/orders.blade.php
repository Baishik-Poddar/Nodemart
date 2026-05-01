@extends('layouts.nodemart')

@section('title', 'My Orders')

@section('content')
    <h1 class="nm-page-title">My Orders</h1>

    @if($orders->isEmpty())
        <p class="nm-empty">No orders found yet.</p>
    @else
        <div class="nm-orders-list">
            @foreach($orders as $order)
                <article class="nm-order-card">
                    <div>
                        <h3>Order #{{ $order->id }}</h3>
                        <p>{{ $order->items_count }} items</p>
                        <p>Total: ₹{{ number_format((float) $order->grand_total, 2) }}</p>
                        <p>Payment: <strong>{{ ucfirst($order->payment_status) }}</strong></p>
                    </div>
                    <div class="nm-order-card__actions">
                        <a href="{{ route('store.orders.show', $order) }}" class="nm-btn">View Details</a>
                        @if($order->payment_status !== 'paid')
                            <form method="post" action="{{ route('store.orders.retry', $order) }}">
                                @csrf
                                <button type="submit" class="nm-btn nm-btn--warn">Retry Payment</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div class="nm-pagination">{{ $orders->links() }}</div>
    @endif
@endsection
