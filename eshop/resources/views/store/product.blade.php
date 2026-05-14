@extends('layouts.nodemart')

@section('title', $product->name)

@section('content')
    @php
        $variants = $product->attributes
            ->where('status', true)
            ->sortBy('selling_price')
            ->values();
        $selected = $variants->first();
        $images = $product->images;
        $specs = $product->specifications->groupBy(fn ($item) => $item->spec_group ?: 'General');
        $selectedImage = $selected && $selected->variant_image
            ? asset('front/images/products/' . $selected->variant_image)
            : 'https://placehold.co/700x700?text=No+Image';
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
                <img
                    id="productMainImage"
                    src="{{ $selectedImage }}"
                    data-fallback-image="{{ $selectedImage }}"
                    alt="{{ $product->name }}"
                >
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
            <p class="nm-product-info__price" id="productSellingPrice">₹{{ number_format((float) ($selected?->selling_price ?? 0), 2) }}</p>
            <p class="nm-product-info__mrp {{ (($selected?->mrp ?? 0) > ($selected?->selling_price ?? 0)) ? '' : 'd-none' }}" id="productMrpPrice">
                MRP ₹{{ number_format((float) ($selected?->mrp ?? 0), 2) }}
            </p>
            <p class="nm-product-info__stock {{ ($selected?->stock ?? 0) > 0 ? 'is-in' : 'is-out' }}" id="productStockLabel">
                {{ ($selected?->stock ?? 0) > 0 ? 'In stock' : 'Out of stock' }}
            </p>

            @auth
                <form method="post" action="{{ route('store.cart.add', $product) }}" class="nm-add-to-cart-form">
                    @csrf
                    <label for="attribute_id">Variant</label>
                    <select name="attribute_id" id="attribute_id" required>
                        @foreach($variants as $variant)
                            @php
                                $variantImage = $variant->variant_image
                                    ? asset('front/images/products/' . $variant->variant_image)
                                    : $selectedImage;
                            @endphp
                            <option
                                value="{{ $variant->id }}"
                                data-image="{{ $variantImage }}"
                                data-name="{{ $variant->variant_name ?: ($variant->color ?: 'Default') }}"
                                data-selling-price="{{ number_format((float) $variant->selling_price, 2, '.', '') }}"
                                data-mrp="{{ number_format((float) $variant->mrp, 2, '.', '') }}"
                                data-stock="{{ (int) $variant->stock }}"
                                @selected((int) ($selected?->id ?? 0) === (int) $variant->id)
                            >
                                {{ $variant->variant_name ?: ($variant->color ?: 'Default') }} - ₹{{ number_format((float) $variant->selling_price, 2) }}
                            </option>
                        @endforeach
                    </select>

                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="{{ max(1, min(10, (int) ($selected?->stock ?? 1))) }}" value="1">

                    <div class="nm-product-info__actions">
                        <button type="submit" name="submit_action" value="add_to_cart" class="nm-btn nm-btn--primary">Add to Cart</button>
                        <button type="submit" name="submit_action" value="buy_now" class="nm-btn nm-btn--warn">Buy Now</button>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const variantSelect = document.getElementById('attribute_id');
    const mainImage = document.getElementById('productMainImage');
    const sellingPrice = document.getElementById('productSellingPrice');
    const mrpPrice = document.getElementById('productMrpPrice');
    const stockLabel = document.getElementById('productStockLabel');
    const quantityInput = document.getElementById('quantity');

    if (!variantSelect || !mainImage || !sellingPrice || !mrpPrice || !stockLabel || !quantityInput) {
        return;
    }

    const fallbackImage = mainImage.dataset.fallbackImage || mainImage.src;

    const applyVariant = () => {
        const selectedOption = variantSelect.options[variantSelect.selectedIndex];
        if (!selectedOption) {
            return;
        }

        const image = selectedOption.dataset.image || fallbackImage;
        const price = parseFloat(selectedOption.dataset.sellingPrice || '0');
        const mrp = parseFloat(selectedOption.dataset.mrp || '0');
        const stock = parseInt(selectedOption.dataset.stock || '0', 10);
        const quantityMax = Math.max(1, Math.min(10, stock));

        mainImage.src = image;
        mainImage.alt = selectedOption.dataset.name || mainImage.alt;
        sellingPrice.textContent = `₹${price.toFixed(2)}`;

        if (mrp > price) {
            mrpPrice.classList.remove('d-none');
            mrpPrice.textContent = `MRP ₹${mrp.toFixed(2)}`;
        } else {
            mrpPrice.classList.add('d-none');
            mrpPrice.textContent = '';
        }

        if (stock > 0) {
            stockLabel.textContent = 'In stock';
            stockLabel.classList.add('is-in');
            stockLabel.classList.remove('is-out');
        } else {
            stockLabel.textContent = 'Out of stock';
            stockLabel.classList.add('is-out');
            stockLabel.classList.remove('is-in');
        }

        quantityInput.max = String(quantityMax);
        if (parseInt(quantityInput.value || '1', 10) > quantityMax) {
            quantityInput.value = String(quantityMax);
        }
    };

    variantSelect.addEventListener('change', applyVariant);
    applyVariant();
});
</script>
@endpush
