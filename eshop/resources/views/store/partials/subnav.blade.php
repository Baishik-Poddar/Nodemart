<nav class="nm-subnav" aria-label="Secondary">
    <button type="button" class="nm-subnav__menu" id="nm-menu-open" aria-expanded="false" aria-controls="nm-drawer">
        <i class="fas fa-bars" aria-hidden="true"></i>
        MENU
    </button>
    <div class="nm-subnav__center">
        <a href="{{ route('store.home') }}">Home</a>
        <a href="{{ route('store.search') }}">All Products</a>
        @auth
            <a href="{{ route('store.orders') }}">My Orders</a>
        @endauth
    </div>
</nav>
