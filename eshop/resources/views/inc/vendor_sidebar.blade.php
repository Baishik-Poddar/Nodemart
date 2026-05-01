<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Vendor</div>

            <a class="nav-link {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}" href="{{ route('vendor.dashboard') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                Dashboard
            </a>

            <a class="nav-link collapsed {{ request()->is('vendor/products*') || request()->routeIs('vendor.my_products') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#vendorProducts" aria-expanded="{{ request()->is('vendor/products*') || request()->routeIs('vendor.my_products') ? 'true' : 'false' }}" aria-controls="vendorProducts">
                <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                My Products
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse {{ request()->is('vendor/products*') || request()->routeIs('vendor.my_products') ? 'show' : '' }}" id="vendorProducts" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <a class="nav-link {{ request()->routeIs('vendor.my_products') ? 'active' : '' }}" href="{{ route('vendor.my_products') }}">Product Summary</a>
                    <a class="nav-link {{ request()->routeIs('vendor.products.create') ? 'active' : '' }}" href="{{ route('vendor.products.create') }}">Add Product</a>
                    <a class="nav-link {{ request()->routeIs('vendor.products.index') ? 'active' : '' }}" href="{{ route('vendor.products.index') }}">List Products</a>
                </nav>
            </div>

            <a class="nav-link {{ request()->routeIs('vendor.orders.index') || request()->routeIs('vendor.my_orders') ? 'active' : '' }}" href="{{ route('vendor.my_orders') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-shopping-bag"></i></div>
                My Orders
            </a>

            <a class="nav-link {{ request()->routeIs('vendor.my_revenue') ? 'active' : '' }}" href="{{ route('vendor.my_revenue') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-wallet"></i></div>
                My Revenue
            </a>
        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        <div class="border-secondary border-opacity-25">
            <p class="small text-white-50 mb-1 text-truncate">{{Auth::guard('admin')->user()->name}}</p>
            <a href="{{ url('admin/logout') }}" class="btn btn-outline-light btn-sm w-100">Log out</a>
        </div>
    </div>
</nav>

