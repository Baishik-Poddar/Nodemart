@extends('layouts.nodemart')

@section('title', 'My Orders')

@section('content')
    <h1 class="nm-page-title">My Orders</h1>

    @if($orders->isEmpty())
        <p class="nm-empty">No orders found yet.</p>
    @else
        <div class="nm-orders-page">
            <aside class="nm-orders-filters">
                <h3>Filters</h3>
                <form method="get" action="{{ route('store.orders') }}" class="nm-orders-filter-form">
                    <label>
                        Search your orders
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by order id, name, email">
                    </label>
                    <label>
                        Payment status
                        <select name="payment_status">
                            <option value="">All</option>
                            @foreach(['paid' => 'Paid', 'pending' => 'Pending', 'due' => 'Due', 'failed' => 'Failed'] as $value => $label)
                                <option value="{{ $value }}" {{ request('payment_status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        Order time
                        <select name="order_time">
                            <option value="">All time</option>
                            <option value="last_30_days" {{ request('order_time') === 'last_30_days' ? 'selected' : '' }}>Last 30 days</option>
                            <option value="2024" {{ request('order_time') === '2024' ? 'selected' : '' }}>2024</option>
                            <option value="2023" {{ request('order_time') === '2023' ? 'selected' : '' }}>2023</option>
                            <option value="older" {{ request('order_time') === 'older' ? 'selected' : '' }}>Older</option>
                        </select>
                    </label>
                    <button class="nm-btn nm-btn--primary nm-btn--block" type="submit">Search Orders</button>
                </form>
            </aside>
            <div class="nm-orders-list">
                @foreach($orders as $order)
                    @php
                        $primaryItem = $order->items->first();
                        $variantImage = $primaryItem?->product?->attributes?->firstWhere('id', $primaryItem->product_attribute_id)?->variant_image
                            ?? $primaryItem?->product?->attributes?->first()?->variant_image;
                        $productImage = !empty($variantImage)
                            ? asset('front/images/products/' . $variantImage)
                            : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22100%22 height=%22100%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%2210%22%3ENo image%3C/text%3E%3C/svg%3E';
                        $statusText = strtolower((string) $order->order_status) === 'delivered'
                            ? 'Delivered on ' . $order->updated_at->format('M d')
                            : ucfirst((string) $order->order_status) . ' on ' . $order->updated_at->format('M d');
                    @endphp
                    <article class="nm-order-card nm-order-card--flipkart">
                        <div class="nm-order-card__product">
                            <img src="{{ $productImage }}" alt="{{ $primaryItem?->product_name ?? 'Product' }}" loading="lazy">
                            <div>
                                <h3>{{ $primaryItem?->product_name ?? ('Order #' . $order->id) }}</h3>
                                <p class="nm-order-card__subtext">Color: {{ $primaryItem?->product_color ?: 'Default' }}</p>
                                @if($order->items_count > 1)
                                    <p class="nm-order-card__subtext">+{{ $order->items_count - 1 }} more item(s)</p>
                                @endif
                            </div>
                        </div>
                        <div class="nm-order-card__price">
                            <strong>₹{{ number_format((float) ($primaryItem?->product_price ?? $order->grand_total), 2) }}</strong>
                        </div>
                        <div class="nm-order-card__status">
                            <p><strong>{{ $statusText }}</strong></p>
                            <p>{{ strtolower((string) $order->order_status) === 'delivered' ? 'Your item has been delivered' : ('Payment: ' . ucfirst($order->payment_method ?? 'online') . ' · ' . ucfirst($order->payment_status)) }}</p>
                        </div>
                        <div class="nm-order-card__actions">
                            <a href="{{ route('store.orders.show', $order) }}" class="nm-btn">View Details</a>
                            @if($order->payment_method === 'online' && $order->payment_status !== 'paid')
                                <form method="post" action="{{ route('store.orders.retry', $order) }}">
                                    @csrf
                                    <button type="submit" class="nm-btn nm-btn--warn">Retry Payment</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
        <div class="nm-pagination">{{ $orders->links() }}</div>
    @endif
@endsection
