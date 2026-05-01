<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            @php
                                $adminUser = Auth::guard('admin')->user();
                                $isSuperadmin = $adminUser && $adminUser->role === 'superadmin';
                                $isSubadmin = $adminUser && $adminUser->role === 'subadmin';
                                $isVendor = $adminUser && $adminUser->role === 'vendor';
                                $subadminId = $adminUser?->id;
                                $dashboardUrl = $isSubadmin
                                    ? route('subadmin.dashboard')
                                    : ($isVendor ? route('vendor.dashboard') : route('dashboard.index'));

                                $canViewCategories = $adminUser && ($isSuperadmin || $adminUser->hasPermission('categories', 'view'));
                                $canEditCategories = $adminUser && ($isSuperadmin || $adminUser->hasPermission('categories', 'edit'));
                                $canViewProducts = $adminUser && ($isSuperadmin || $adminUser->hasPermission('products', 'view') || $adminUser->hasPermission('vendors', 'full'));
                                $canEditProducts = $adminUser && ($isSuperadmin || $adminUser->hasPermission('products', 'edit'));
                                $canViewOrders = $adminUser && ($isSuperadmin || $adminUser->hasPermission('orders', 'view'));
                                $canViewBrands = $adminUser && ($isSuperadmin || $adminUser->hasPermission('brands', 'view'));
                                $canEditVendors = $adminUser && ($isSuperadmin || $adminUser->hasPermission('vendors', 'edit'));
                                $canViewVendors = $adminUser && ($isSuperadmin || $adminUser->hasPermission('vendors', 'view') || $adminUser->hasPermission('vendors', 'edit'));
                            @endphp
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="{{ $dashboardUrl }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                                Dashboard
                            </a>
                            @if(!$isSubadmin)
                                <a class="nav-link" href="{{ route('admin.updatepassword') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-shield-alt"></i></div>
                                    Update Password
                                </a>
                                <a class="nav-link" href="{{ route('admin.updatedetails') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-shield-alt"></i></div>
                                    Update Personal Details
                                </a>
                            @endif
                            @if($isSuperadmin)
                                <a class="nav-link" href="{{ url('admin/subadmins') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-user-shield"></i></div>
                                     Subadmins
                                </a>
                            @endif
                            @if($canViewCategories)
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Manage Category
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    @if($canEditCategories)
                                        <a class="nav-link" href="{{ $isSubadmin ? route('subadmins.categories.create', ['subadminId' => $subadminId]) : route('addcat') }}">Add Category</a>
                                    @endif
                                    <a class="nav-link" href="{{ $isSubadmin ? route('subadmins.categories.index', ['subadminId' => $subadminId]) : route('list-cat') }}">List Category</a>
                                </nav>
                            </div>
                            @endif

                            @if($canViewProducts)
                            <a class="nav-link collapsed {{ request()->is('admin/products*') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts2" aria-expanded="{{ request()->is('admin/products*') ? 'true' : 'false' }}" aria-controls="collapseLayouts2">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Manage Product
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse {{ request()->is('admin/products*') ? 'show' : '' }}" id="collapseLayouts2" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    @if($canEditProducts)
                                        <a class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}" href="{{ $isSubadmin ? route('subadmins.products.create', ['subadminId' => $subadminId]) : route('products.create') }}">Add Product</a>
                                    @endif
                                    <a class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ $isSubadmin ? route('subadmins.products.index', ['subadminId' => $subadminId]) : route('products.index') }}">List Products</a>
                                </nav>
                            </div>
                            @endif

                            @if($canViewBrands)
                            <a class="nav-link collapsed {{ request()->is('admin/brands*') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#collapseBrands" aria-expanded="{{ request()->is('admin/brands*') ? 'true' : 'false' }}" aria-controls="collapseBrands">
                                <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                                Manage Brands
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse {{ request()->is('admin/brands*') ? 'show' : '' }}" id="collapseBrands" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{ request()->routeIs('brands.create') ? 'active' : '' }}" href="{{ $isSubadmin ? route('subadmins.brands.create', ['subadminId' => $subadminId]) : route('brands.create') }}">Add Brand</a>
                                    <a class="nav-link {{ request()->routeIs('brands.index') ? 'active' : '' }}" href="{{ $isSubadmin ? route('subadmins.brands.index', ['subadminId' => $subadminId]) : route('brands.index') }}">List Brands</a>
                                </nav>
                            </div>
                            @endif

                            <a class="nav-link collapsed {{ request()->is('admin/banners*') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#collapseBanners" aria-expanded="{{ request()->is('admin/banners*') ? 'true' : 'false' }}" aria-controls="collapseBanners">
                                <div class="sb-nav-link-icon"><i class="fas fa-images"></i></div>
                                Manage Banners
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse {{ request()->is('admin/banners*') ? 'show' : '' }}" id="collapseBanners" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{ request()->routeIs('banners.create') ? 'active' : '' }}" href="{{ route('banners.create') }}">Add Banner</a>
                                    <a class="nav-link {{ request()->routeIs('banners.index') ? 'active' : '' }}" href="{{ route('banners.index') }}">List Banners</a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed {{ request()->is('admin/cms-pages*') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCms" aria-expanded="{{ request()->is('admin/cms-pages*') ? 'true' : 'false' }}" aria-controls="collapseCms">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                Manage CMS
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse {{ request()->is('admin/cms-pages*') ? 'show' : '' }}" id="collapseCms" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{ request()->routeIs('cms-pages.create') ? 'active' : '' }}" href="{{ route('cms-pages.create') }}">Add Page</a>
                                    <a class="nav-link {{ request()->routeIs('cms-pages.index') ? 'active' : '' }}" href="{{ route('cms-pages.index') }}">List Pages</a>
                                </nav>
                            </div>

                            <a class="nav-link collapsed {{ request()->is('admin/coupons*') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCoupons" aria-expanded="{{ request()->is('admin/coupons*') ? 'true' : 'false' }}" aria-controls="collapseCoupons">
                                <div class="sb-nav-link-icon"><i class="fas fa-ticket-alt"></i></div>
                                Manage Coupons
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse {{ request()->is('admin/coupons*') ? 'show' : '' }}" id="collapseCoupons" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link {{ request()->routeIs('coupons.create') ? 'active' : '' }}" href="{{ route('coupons.create') }}">Add Coupon</a>
                                    <a class="nav-link {{ request()->routeIs('coupons.index') ? 'active' : '' }}" href="{{ route('coupons.index') }}">List Coupons</a>
                                </nav>
                            </div>

                            @if($canViewVendors)
                                <a class="nav-link {{ request()->routeIs('admin.vendors.index') ? 'active' : '' }}" href="{{ $isSubadmin ? route('subadmins.vendors.index', ['subadminId' => $subadminId]) : route('admin.vendors.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                                    Manage Vendors
                                </a>
                            @endif

                            @if($canViewOrders)
                                <a class="nav-link {{ request()->routeIs('admin.orders.index') ? 'active' : '' }}" href="{{ $isSubadmin ? route('subadmins.orders.index', ['subadminId' => $subadminId]) : route('admin.orders.index') }}">
                                    <div class="sb-nav-link-icon"><i class="fas fa-shopping-bag"></i></div>
                                    Orders
                                </a>
                            @endif

                            


                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                            <div class=" border-secondary border-opacity-25">
                            <p class="small text-white-50 mb-1 text-truncate"  title="">{{Auth::guard('admin')->user()->name}}</p>
                            <a href="{{ url('admin/logout') }}" class="btn btn-outline-light btn-sm w-100">Log out</a>
                            </div>
                    </div>
                </nav>