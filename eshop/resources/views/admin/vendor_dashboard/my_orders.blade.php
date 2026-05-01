<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>My Orders</title>
    <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
@include('inc/top')
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">@include('inc/vendor_sidebar')</div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">My Orders</h1>
                <p class="text-muted">You can update shipping status only for your items.</p>
                <div class="card my-4"><div class="card-body">
                    <table class="table">
                        <thead><tr><th>Item</th><th>Order</th><th>Product</th><th>Qty</th><th>Price</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->order_id }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->product_qty }}</td>
                                <td>{{ $item->product_price }}</td>
                                <td>{{ $item->item_status }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div></div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
