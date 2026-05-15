<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Subadmin Dashboard</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="{{ url('/admin/css/styles.css') }}" rel="stylesheet" />
    </head>
    <body class="sb-nav-fixed">
        @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">@include('inc/sidebar')</div>
            <div id="layoutSidenav_content">
                <main>
                    @php
                        $admin = Auth::guard('admin')->user();
                        $modules = [
                            'categories' => ['label' => 'Categories', 'icon' => 'fa-layer-group', 'route' => 'subadmins.categories.index'],
                            'products' => ['label' => 'Products', 'icon' => 'fa-box-open', 'route' => 'subadmins.products.index'],
                            'brands' => ['label' => 'Brands', 'icon' => 'fa-tags', 'route' => 'subadmins.brands.index'],
                            'orders' => ['label' => 'Orders', 'icon' => 'fa-cart-shopping', 'route' => 'subadmins.orders.index'],
                            'vendors' => ['label' => 'Vendors', 'icon' => 'fa-store', 'route' => 'subadmins.vendors.index'],
                        ];
                    @endphp
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Subadmin Dashboard</h1>
                        <p class="text-muted mb-4">Welcome, {{ $admin->name }}. Access below reflects your assigned permissions.</p>

                        @if(session('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row g-3">
                            @foreach($modules as $key => $module)
                                @php
                                    $hasView = $admin->hasPermission($key, 'view');
                                    $level = $admin->permissionLevel($key);
                                @endphp
                                <div class="col-md-6 col-xl-4">
                                    <div class="card h-100 {{ $hasView ? '' : 'border-secondary' }}">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h5 class="card-title mb-0">{{ $module['label'] }}</h5>
                                                <i class="fas {{ $module['icon'] }} text-primary"></i>
                                            </div>
                                            <p class="mb-3">
                                                Access:
                                                @if($level)
                                                    <span class="badge bg-info text-dark">{{ strtoupper($level) }}</span>
                                                @else
                                                    <span class="badge bg-secondary">NO ACCESS</span>
                                                @endif
                                            </p>
                                            @if($hasView)
                                                <a href="{{ route($module['route'], ['subadminId' => $admin->id]) }}" class="btn btn-sm btn-primary">Open {{ $module['label'] }}</a>
                                            @else
                                                <button type="button" class="btn btn-sm btn-secondary" disabled>Locked</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @include('admin.partials.staff-password-reset-section', [
                            'staffSubadminPasswordResets' => $staffSubadminPasswordResets,
                            'staffVendorPasswordResets' => $staffVendorPasswordResets,
                            'staffPasswordResetStats' => $staffPasswordResetStats,
                        ])
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ url('/admin/js/scripts.js') }}"></script>
    </body>
</html>
