@php
    $qHeader = $searchQuery ?? request('q', '');
    $isWishlisted = fn($id) => in_array($id, $wishlistProductIds ?? [], true);
@endphp
<header class="nm-header">
    <div class="nm-header__inner">

        {{-- Logo --}}
        <a href="{{ route('store.home') }}" class="nm-logo nm-logo--compact">
            <svg class="nm-logo__icon" viewBox="0 0 48 40" aria-hidden="true" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8 28 L24 8 L40 28" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="24" cy="28" r="4" fill="currentColor"/>
                <circle class="nm-logo-accent" cx="12" cy="20" r="3" fill="currentColor"/>
                <circle class="nm-logo-accent" cx="36" cy="20" r="3" fill="currentColor"/>
            </svg>
            <div class="nm-logo__text">
                <span>Node</span><span>mart</span>
            </div>
        </a>

        {{-- Search bar --}}
        <form class="nm-search nm-search--header" action="{{ route('store.search') }}" method="get" role="search">
            <input type="search" name="q" value="{{ $qHeader }}" placeholder="Search for Products, Brands and More" aria-label="Search products">
            <button type="submit" aria-label="Submit search"><i class="fas fa-search"></i></button>
        </form>

        {{-- Right-side actions --}}
        <div class="nm-header__actions">

            {{-- Theme toggle --}}
            <button type="button" class="nm-theme-toggle nm-header-icon-btn" id="nm-theme-toggle"
                title="Toggle light / dark mode" aria-label="Toggle light and dark mode">
                <i class="fas fa-sun nm-icon-sun" aria-hidden="true"></i>
                <i class="fas fa-moon nm-icon-moon" aria-hidden="true"></i>
                <span class="nm-icon-label">Theme</span>
            </button>

            @auth
                {{-- Logged-in user --}}
                <span class="nm-header-icon-btn nm-header-icon-btn--name" title="{{ Auth::user()->email }}">
                    <i class="far fa-user-circle" aria-hidden="true"></i>
                    <span class="nm-icon-label nm-username-label">Hi, {{ Auth::user()->name }}</span>
                </span>
                <a href="{{ route('store.orders') }}" class="nm-header-icon-btn">
                    <i class="fas fa-box-open" aria-hidden="true"></i>
                    <span class="nm-icon-label">Orders</span>
                </a>
                <a href="{{ route('customer.logout') }}" class="nm-header-icon-btn">
                    <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                    <span class="nm-icon-label">Logout</span>
                </a>
            @else
                <a href="{{ route('mylogin') }}" class="nm-header-icon-btn">
                    <i class="far fa-user-circle" aria-hidden="true"></i>
                    <span class="nm-icon-label">Login</span>
                </a>
                <a href="{{ url('/reg') }}" class="nm-header-icon-btn">
                    <i class="far fa-edit" aria-hidden="true"></i>
                    <span class="nm-icon-label">Register</span>
                </a>
            @endauth

            {{-- Wishlist with badge --}}
            <a href="{{ route('store.wishlist') }}" class="nm-header-icon-btn">
                <span class="nm-icon-wrap">
                    <i class="far fa-heart" aria-hidden="true"></i>
                    @if(($headerWishlistCount ?? 0) > 0)
                        <span class="nm-badge" aria-label="{{ $headerWishlistCount }} wishlist items">{{ $headerWishlistCount }}</span>
                    @endif
                </span>
                <span class="nm-icon-label">Wishlist</span>
            </a>

            <div class="nm-header-more">
                <button type="button" class="nm-header-icon-btn nm-header-more__trigger" id="nm-more-trigger" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-angle-down" aria-hidden="true"></i>
                    <span class="nm-icon-label">More</span>
                </button>
                <div class="nm-header-more__menu" id="nm-more-menu" role="menu" aria-label="More options">
                    <a href="{{ route('store.vendor.apply') }}" role="menuitem">
                        <i class="fas fa-store"></i>
                        <span>Become a Seller</span>
                    </a>
                    <a href="{{ route('store.orders') }}" role="menuitem">
                        <i class="fas fa-bell"></i>
                        <span>Notification Settings</span>
                    </a>
                    <a href="tel:+910114567000" role="menuitem">
                        <i class="fas fa-headset"></i>
                        <span>24x7 Customer Care</span>
                    </a>
                    <a href="mailto:support@nodemart.in" role="menuitem">
                        <i class="fas fa-bullhorn"></i>
                        <span>Advertise on Nodemart</span>
                    </a>
                </div>
            </div>

            {{-- Cart with badge --}}
            <a href="{{ route('store.cart') }}" class="nm-header-icon-btn nm-header-icon-btn--cart" aria-label="Shopping cart">
                <span class="nm-icon-wrap">
                    <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                    @if(($headerCartCount ?? 0) > 0)
                        <span class="nm-badge" aria-label="{{ $headerCartCount }} cart items">{{ $headerCartCount }}</span>
                    @endif
                </span>
                <span class="nm-icon-label">
                    {{ (int)($headerCartCount ?? 0) }} item(s)&nbsp;—&nbsp;₹{{ number_format((float)($headerCartAmount ?? 0), 2) }}
                </span>
            </a>

        </div>{{-- /.nm-header__actions --}}
    </div>{{-- /.nm-header__inner --}}
</header>
