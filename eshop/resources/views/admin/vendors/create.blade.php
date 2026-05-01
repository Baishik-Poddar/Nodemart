<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Add Vendor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
@include('inc/top')
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">@include('inc/sidebar')</div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Add Vendor</h1>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <div class="card my-4">
                    <div class="card-body">
                        <form method="post" action="{{ $storeRoute ?? route('admin.vendors.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                                <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                                <div class="col-md-6"><label>Mobile</label><input type="text" name="mobile" class="form-control"></div>
                                <div class="col-md-6"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                                <div class="col-md-6"><label>Shop Name</label><input type="text" name="shop_name" class="form-control"></div>
                                <div class="col-md-6"><label>Shop Contact</label><input type="text" name="shop_contact" class="form-control"></div>
                                <div class="col-md-12"><label>Shop Address</label><input type="text" name="shop_address" class="form-control"></div>
                                <div class="col-md-6"><label>GST Number</label><input type="text" name="gst_number" class="form-control" required></div>
                                <div class="col-md-6"><label>PAN Number</label><input type="text" name="pan_number" class="form-control" required></div>
                                <div class="col-md-4">
                                    <label>Status</label>
                                    <select name="status" class="form-select">
                                        <option value="1">Approved</option>
                                        <option value="0">Suspended</option>
                                    </select>
                                </div>
                            </div>
                            <button class="btn btn-primary mt-3" type="submit">Create Vendor</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        @include('inc/foot')
    </div>
</div>
</body>
</html>
