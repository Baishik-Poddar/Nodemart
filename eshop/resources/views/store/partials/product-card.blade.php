@php
    $firstVariant = $product->attributes->sortBy('selling_price')->first();
    $imgUrl = !empty($firstVariant?->variant_image)
        ? asset('front/images/products/' . $firstVariant->variant_image)
        : 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22220%22 height=%22220%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22220%22 height=%22220%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%2214%22%3ENo image%3C/text%3E%3C/svg%3E';
    $minPrice = (float) ($product->attributes->min('selling_price') ?? 0);
    $maxMrp   = (float) ($product->attributes->max('mrp') ?? $minPrice);
    $discount = $maxMrp > 0 ? (int) round((($maxMrp - $minPrice) / $maxMrp) * 100) : 0;
    $inStock  = (int) $product->attributes->sum('stock') > 0;
    $inWishlist = in_array($product->id, $wishlistProductIds ?? [], true);
    $isOrdered = in_array($product->id, $orderedProductIds ?? [], true);
@endphp
<li class="nm-product-card">
    <a href="{{ route('store.product', $product) }}" class="nm-product-card__anchor">
        <div class="nm-product-card__img">
            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" loading="lazy" width="220" height="220"
                onerror="this.onerror=null;this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22220%22 height=%22220%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22220%22 height=%22220%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-family=%22sans-serif%22 font-size=%228%22%3ENo image%3C/text%3E%3C/svg%3E';">
            @if($discount > 0)
                <span class="nm-product-card__discount">{{ $discount }}% off</span>
            @endif
        </div>
        <div class="nm-product-card__body">
            <h3 class="nm-product-card__name">{{ $product->name }}</h3>
            @if($isOrdered)
                <span class="nm-product-card__ordered-tag">Ordered</span>
            @endif
            <p class="nm-product-card__cat">{{ $product->category->cname ?? '' }}</p>
            <div class="nm-product-card__price-row">
                <p class="nm-product-card__price">₹{{ number_format($minPrice, 2) }}</p>
                @if($maxMrp > $minPrice)
                    <p class="nm-product-card__mrp">₹{{ number_format($maxMrp, 2) }}</p>
                @endif
            </div>
            <p class="nm-product-card__stock {{ $inStock ? 'is-in' : 'is-out' }}">
                {{ $inStock ? 'In stock' : 'Out of stock' }}
            </p>
        </div>
    </a>

    {{-- Wishlist toggle button --}}
    <form method="post" action="{{ route('store.wishlist.toggle', $product) }}" class="nm-card-wishlist-form">
        @csrf
        <button type="submit"
            class="nm-card-wishlist-btn {{ $inWishlist ? 'nm-card-wishlist-btn--active' : '' }}"
            title="{{ $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}"
            aria-label="{{ $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}">
            <i class="{{ $inWishlist ? 'fas' : 'far' }} fa-heart" aria-hidden="true"></i>
        </button>
    </form>
</li>
