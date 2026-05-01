@extends('layouts.nodemart')

@section('title', $q !== '' ? 'Search — '.$q : 'Search')

@section('content')
    <nav class="nm-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('store.home') }}"><i class="fas fa-home" aria-hidden="true"></i></a>
        <span aria-hidden="true">→</span>
        <span>Search</span>
    </nav>

    <h1 class="nm-page-title">Search{{ $q !== '' ? ' - '.$q : '' }}</h1>

    <form class="nm-refine" method="get" action="{{ route('store.search') }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Keywords" aria-label="Search keywords">
        <select name="category" aria-label="Category filter">
            <option value="">All Categories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->cat_id }}" @selected((string) $categoryId === (string) $cat->cat_id)>{{ $cat->cname }}</option>
            @endforeach
        </select>
        <button type="submit" class="nm-btn-search-wide">SEARCH</button>
    </form>

    <h2 class="nm-section-title">Products meeting the search criteria</h2>

    <div id="nm-product-area" class="nm-products nm-products--grid">
        <div class="nm-toolbar">
            <div class="nm-view-toggle" role="group" aria-label="Layout">
                <button type="button" data-nm-view="grid" class="is-active" title="Grid view" aria-label="Grid view"><i class="fas fa-th" aria-hidden="true"></i></button>
                <button type="button" data-nm-view="list" title="List view" aria-label="List view"><i class="fas fa-list" aria-hidden="true"></i></button>
            </div>
            <form class="nm-toolbar__sort" method="get" action="{{ route('store.search') }}" id="nm-sort-form">
                <input type="hidden" name="q" value="{{ $q }}">
                <input type="hidden" name="category" value="{{ $categoryId }}">
                <span class="nm-search-result-count">{{ $products->total() }} results</span>
                <label>
                    Sort By:
                    <select name="sort" aria-label="Sort by" onchange="this.form.submit()">
                        <option value="default" @selected($sort === 'default')>Default</option>
                        <option value="name" @selected($sort === 'name')>Name (A–Z)</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price (low to high)</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price (high to low)</option>
                    </select>
                </label>
                <label>
                    Show:
                    <select name="show" aria-label="Results per page" onchange="this.form.submit()">
                        <option value="12" @selected((int) $perPage === 12)>12</option>
                        <option value="24" @selected((int) $perPage === 24)>24</option>
                        <option value="36" @selected((int) $perPage === 36)>36</option>
                    </select>
                </label>
            </form>
        </div>

        @if($products->isEmpty())
            <p class="nm-empty">No products match your criteria. Try different keywords or clear the category filter.</p>
        @else
            <ul class="nm-product-grid">
                @foreach ($products as $product)
                    @include('store.partials.product-card', ['product' => $product])
                @endforeach
            </ul>

            <div class="nm-pagination">
                {{ $products->onEachSide(1)->links() }}
            </div>
        @endif
    </div>
@endsection
