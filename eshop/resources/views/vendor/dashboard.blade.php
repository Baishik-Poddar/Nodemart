<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Vendor Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    </head>
    <body class="sb-nav-fixed">
        @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">@include('inc/vendor_sidebar')</div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Vendor Dashboard</h1>
                        <p class="text-muted mb-4">Welcome, {{ Auth::guard('admin')->user()->name }}. Manage your catalog and order pipeline here.</p>
                        <div class="row g-3">
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-box me-2 text-primary"></i>Products</h5>
                                        <p class="card-text">Create and maintain your product catalog.</p>
                                        <a href="{{ route('vendor.products.index') }}" class="btn btn-primary btn-sm">Manage Products</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-plus-circle me-2 text-success"></i>Add Product</h5>
                                        <p class="card-text">Quickly add a new listing for your store.</p>
                                        <a href="{{ route('vendor.products.create') }}" class="btn btn-success btn-sm">Add New</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-shopping-bag me-2 text-warning"></i>Orders</h5>
                                        <p class="card-text">Track and update order item statuses.</p>
                                        <a href="{{ route('vendor.orders.index') }}" class="btn btn-warning btn-sm">View Orders</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{url('/admin/js/scripts.js')}}"></script>
    </body>
</html>

