@extends('layouts.nodemart')

@section('title', 'Shop')

@section('content')
    <section class="nm-hero-slider" id="nm-home-slider">
        @forelse($sliderBanners as $index => $banner)
            @php
                $image = asset('front/images/banners/' . $banner->banner_image);
            @endphp
            <a href="{{ $banner->banner_link ?: route('store.search') }}" class="nm-hero-slide {{ $index === 0 ? 'is-active' : '' }}">
                <img src="{{ $image }}" alt="{{ $banner->banner_alt ?: $banner->banner_title ?: 'Banner' }}" loading="lazy">
            </a>
        @empty
            <div class="nm-hero nm-hero--fallback">
                <h1>Welcome to Nodemart</h1>
                <p>Electronics, robotics, and DIY components with a streamlined checkout and secure online payment.</p>
            </div>
        @endforelse
    </section>

    @if($fixedBanners->isNotEmpty())
        <section class="nm-home-strip">
            @foreach($fixedBanners as $banner)
                <a href="{{ $banner->banner_link ?: route('store.search') }}" class="nm-home-strip__card">
                    <img src="{{ asset('front/images/banners/' . $banner->banner_image) }}" alt="{{ $banner->banner_alt ?: $banner->banner_title ?: 'Promotion' }}" loading="lazy">
                </a>
            @endforeach
        </section>
    @endif

    <h2 class="nm-section-title">Featured products</h2>

    @if($products->isEmpty())
        <p class="nm-empty">No products listed yet. Add categories and products from the admin dashboard.</p>
    @else
        <div id="nm-product-area" class="nm-products nm-products--grid">
            <div class="nm-toolbar">
                <div class="nm-view-toggle" role="group" aria-label="Layout">
                    <button type="button" data-nm-view="grid" class="is-active" title="Grid view" aria-label="Grid view"><i class="fas fa-th" aria-hidden="true"></i></button>
                    <button type="button" data-nm-view="list" title="List view" aria-label="List view"><i class="fas fa-list" aria-hidden="true"></i></button>
                </div>
                <span class="nm-toolbar__sort">Showing {{ $products->count() }} items</span>
            </div>
            <ul class="nm-product-grid">
                @foreach ($products as $product)
                    @include('store.partials.product-card', ['product' => $product])
                @endforeach
            </ul>
        </div>
    @endif
@endsection
