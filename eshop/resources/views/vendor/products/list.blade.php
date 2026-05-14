<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>My Products</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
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
                        <div class="d-flex justify-content-end mb-3">
                            <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">Add Product</a>
                        </div>

                        @if(session('success_message'))
                            <div class="alert alert-success">{{ session('success_message') }}</div>
                        @endif

                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Variants Price Range</th>
                                                <th>Variants</th>
                                                <th>Total Stock</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($products as $product)
                                                @php
                                                    $minPrice = $product->attributes->min('selling_price');
                                                    $maxPrice = $product->attributes->max('selling_price');
                                                    $activeVariants = $product->attributes->where('status', true);
                                                    $activeVariantCount = $activeVariants->count();
                                                    $totalStock = (int) $activeVariants->sum('stock');
                                                    $variantSummary = $activeVariants->map(function ($variant) {
                                                        $name = $variant->variant_name ?: ($variant->color ?: 'Default');
                                                        return $name . ' (' . (int) $variant->stock . ')';
                                                    })->implode(', ');
                                                @endphp
                                                <tr>
                                                    <td>{{ $product->name }}</td>
                                                    <td>{{ $product->category->cname ?? '-' }}</td>
                                                    <td>
                                                        @if($minPrice !== null && $maxPrice !== null)
                                                            ₹{{ number_format((float) $minPrice, 2) }} - ₹{{ number_format((float) $maxPrice, 2) }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td title="{{ $variantSummary ?: '-' }}">{{ $activeVariantCount }}</td>
                                                    <td>{{ $totalStock }}</td>
                                                    <td>
                                                        @if((int) $product->status === 1)
                                                            <span class="badge bg-success">Approved</span>
                                                        @elseif((int) $product->status === 2)
                                                            <span class="badge bg-danger">Rejected</span>
                                                            @if($product->rejection_reason)
                                                                <div class="small text-muted mt-1">{{ $product->rejection_reason }}</div>
                                                            @endif
                                                        @else
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('vendor.products.edit', $product->id) }}" class="btn btn-sm btn-success">Edit</a>
                                                        <form action="{{ route('vendor.products.destroy', $product->id) }}" method="post" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    {{ $products->links() }}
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
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @if(session('swal_success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Submitted',
                    text: @json(session('swal_success')),
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>
        @endif
    </body>
</html>

