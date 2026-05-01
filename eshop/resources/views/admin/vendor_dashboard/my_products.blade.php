<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>My Products</title>
    <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
@include('inc/top')
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">@include('inc/vendor_sidebar')</div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">My Products</h1>
                <div class="card my-4"><div class="card-body">
                    <table class="table">
                        <thead><tr><th>ID</th><th>Name</th><th>Code</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->pname }}</td>
                                <td>{{ $product->pcode }}</td>
                                <td>{{ $product->status ? 'Active' : 'Inactive' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    {{ $products->links() }}
                </div></div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
