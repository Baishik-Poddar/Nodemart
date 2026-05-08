<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Order Items</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
    </head>
    <body class="sb-nav-fixed">
        @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">@include('inc/sidebar')</div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Order Items</h1>

                        @if(session('success_message'))
                            <div class="alert alert-success">{{ session('success_message') }}</div>
                        @endif

                        <div class="card my-4">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th>Item ID</th>
                                                <th>Order ID</th>
                                                <th>Product</th>
                                                <th>Vendor</th>
                                                <th>Qty</th>
                                                <th>Price</th>
                                                <th>Payment Method</th>
                                                <th>Payment Status</th>
                                                <th>Status</th>
                                                <th>Update</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $item)
                                                <tr>
                                                    <td>{{ $item->id }}</td>
                                                    <td>{{ $item->order_id }}</td>
                                                    <td>{{ $item->product_name }}</td>
                                                    <td>{{ $item->vendor_id ?? '-' }}</td>
                                                    <td>{{ $item->product_qty }}</td>
                                                    <td>{{ $item->product_price }}</td>
                                                    <td>{{ ucfirst((string) ($item->order->payment_method ?? '-')) }}</td>
                                                    <td>{{ ucfirst((string) ($item->order->payment_status ?? '-')) }}</td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $item->item_status }}</span>
                                                    </td>
                                                    <td>
                                                        <form method="post" action="{{ route('admin.orders.items.status', $item->id) }}" class="d-flex gap-2">
                                                            @csrf
                                                            <select class="form-select form-select-sm" name="item_status" style="max-width: 180px;">
                                                                @foreach(['Pending','Processing','Shipped','Delivered','Cancelled','Returned'] as $status)
                                                                    <option value="{{ $status }}" {{ $item->item_status === $status ? 'selected' : '' }}>{{ $status }}</option>
                                                                @endforeach
                                                            </select>
                                                            <button class="btn btn-sm btn-primary" type="submit">Save</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{url('/admin/js/scripts.js')}}"></script>
    </body>
</html>

