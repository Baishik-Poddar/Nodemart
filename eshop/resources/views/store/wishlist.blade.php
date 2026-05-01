@extends('layouts.nodemart')

@section('title', 'My Wishlist')

@section('content')
    <h1 class="nm-page-title">My Wishlist</h1>

    @if($products->isEmpty())
        <div class="nm-empty" style="margin-top:2rem;">
            <i class="far fa-heart" style="font-size:2.5rem;margin-bottom:.75rem;display:block;color:var(--nm-text-muted);"></i>
            Your wishlist is empty.
            <br>
            <a href="{{ route('store.search') }}" class="nm-btn nm-btn--primary" style="margin-top:1rem;display:inline-flex;">
                Browse Products
            </a>
        </div>
    @else
        <p style="color:var(--nm-text-muted);margin-bottom:1.5rem;">{{ $products->count() }} item(s) saved</p>

        <ul class="nm-product-grid">
            @foreach($products as $product)
                @php
                    $firstVariant = $product->attributes->sortBy('selling_price')->first();
                    $imgUrl = !empty($firstVariant?->variant_image)
                        ? asset('front/images/products/' . $firstVariant->variant_image)
                        : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22220%22 height=%22220%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22220%22 height=%22220%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%2214%22%3ENo image%3C/text%3E%3C/svg%3E';
                    $minPrice = (float) ($product->attributes->min('selling_price') ?? 0);
                @endphp
                <li class="nm-product-card">
                    <a href="{{ route('store.product', $product) }}" class="nm-product-card__anchor">
                        <div class="nm-product-card__img">
                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" loading="lazy" width="220" height="220"
                                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22220%22 height=%22220%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22220%22 height=%22220%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%2214%22%3ENo image%3C/text%3E%3C/svg%3E';">
                        </div>
                        <div class="nm-product-card__body">
                            <h3 class="nm-product-card__name">{{ $product->name }}</h3>
                            <p class="nm-product-card__cat">{{ $product->category->cname ?? '' }}</p>
                            <p class="nm-product-card__price">₹{{ number_format($minPrice, 2) }}</p>
                        </div>
                    </a>

                    {{-- Remove from wishlist --}}
                    <form method="post" action="{{ route('store.wishlist.toggle', $product) }}" class="nm-wishlist-remove-form">
                        @csrf
                        <button type="submit" class="nm-wishlist-remove-btn" title="Remove from wishlist" aria-label="Remove from wishlist">
                            <i class="fas fa-heart" aria-hidden="true"></i> Remove
                        </button>
                    </form>

                    {{-- Quick link to product page --}}
                    <a href="{{ route('store.product', $product) }}" class="nm-wishlist-view-btn">View Product</a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
