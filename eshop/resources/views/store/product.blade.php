@extends('layouts.nodemart')

@section('title', $product->name)

@section('content')
    @php
        $variants = $product->attributes->where('status', true);
        $selected = $variants->sortBy('selling_price')->first();
        $images = $product->images;
        $specs = $product->specifications->groupBy(fn ($item) => $item->spec_group ?: 'General');
    @endphp

    <nav class="nm-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.home') }}"><i class="fas fa-home" aria-hidden="true"></i></a>
        <span aria-hidden="true">→</span>
        <a href="{{ route('store.search') }}">Products</a>
        <span aria-hidden="true">→</span>
        <span>{{ $product->name }}</span>
    </nav>

    <section class="nm-product-details">
        <div class="nm-product-gallery">
            <div class="nm-product-gallery__main">
                <img src="{{ $selected && $selected->variant_image ? asset('front/images/products/' . $selected->variant_image) : 'https://placehold.co/700x700?text=No+Image' }}"
                    alt="{{ $product->name }}">
            </div>
            @if($images->isNotEmpty())
                <div class="nm-product-gallery__thumbs">
                    @foreach($images as $image)
                        <img src="{{ asset('front/images/products/' . $image->image) }}" alt="{{ $product->name }} image {{ $loop->iteration }}">
                    @endforeach
                </div>
            @endif
        </div>

        <div class="nm-product-info">
            <h1>{{ $product->name }}</h1>
            <p class="nm-product-info__brand">Brand: {{ $product->brand ?: 'Nodemart' }}</p>
            <p class="nm-product-info__price">₹{{ number_format((float) ($selected?->selling_price ?? 0), 2) }}</p>
            @if(($selected?->mrp ?? 0) > ($selected?->selling_price ?? 0))
                <p class="nm-product-info__mrp">MRP ₹{{ number_format((float) $selected->mrp, 2) }}</p>
            @endif
            <p class="nm-product-info__stock {{ ($selected?->stock ?? 0) > 0 ? 'is-in' : 'is-out' }}">
                {{ ($selected?->stock ?? 0) > 0 ? 'In stock' : 'Out of stock' }}
            </p>

            @auth
                <form method="post" action="{{ route('store.cart.add', $product) }}" class="nm-add-to-cart-form">
                    @csrf
                    <label for="attribute_id">Variant</label>
                    <select name="attribute_id" id="attribute_id" required>
                        @foreach($variants as $variant)
                            <option value="{{ $variant->id }}">
                                {{ $variant->variant_name ?: ($variant->color ?: 'Default') }} - ₹{{ number_format((float) $variant->selling_price, 2) }} (Stock {{ $variant->stock }})
                            </option>
                        @endforeach
                    </select>

                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="10" value="1">

                    <div class="nm-product-info__actions">
                        <button type="submit" class="nm-btn nm-btn--primary">Add to Cart</button>
                        <a href="{{ route('store.checkout') }}" class="nm-btn nm-btn--warn">Buy Now</a>
                    </div>
                </form>
            @else
                <a href="{{ route('mylogin') }}" class="nm-btn nm-btn--primary">Login to add to cart</a>
            @endauth
        </div>
    </section>

    @if($specs->isNotEmpty())
        <section class="nm-specs">
            <h2 class="nm-section-title">Specifications</h2>
            @foreach($specs as $group => $rows)
                <h3>{{ $group }}</h3>
                <table>
                    <tbody>
                        @foreach($rows as $row)
                            <tr>
                                <th>{{ $row->spec_key }}</th>
                                <td>{{ $row->spec_value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </section>
    @endif

    <section>
        <h2 class="nm-section-title">Related products</h2>
        <ul class="nm-product-grid">
            @forelse($relatedProducts as $related)
                @include('store.partials.product-card', ['product' => $related])
            @empty
                <li class="nm-empty">No related products available.</li>
            @endforelse
        </ul>
    </section>
@endsection
