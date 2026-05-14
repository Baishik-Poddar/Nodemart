<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>List Products</title>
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
                        @php
                            $adminUser = Auth::guard('admin')->user();
                            $productRole = \App\Models\AdminsRole::query()
                                ->where('subadmin_id', $adminUser->id)
                                ->where('module', 'products')
                                ->first();
                            $vendorRole = \App\Models\AdminsRole::query()
                                ->where('subadmin_id', $adminUser->id)
                                ->where('module', 'vendors')
                                ->first();
                            $canEditProducts = $adminUser->isSuperadmin() || (bool) ($productRole && ($productRole->edit_access || $productRole->full_access));
                            $canModerateProducts = $adminUser->isSuperadmin()
                                || (bool) ($productRole && ($productRole->edit_access || $productRole->full_access))
                                || (bool) ($vendorRole && $vendorRole->full_access);
                            $canDeleteProducts = $adminUser->isSuperadmin() || (bool) ($productRole && $productRole->full_access);
                            $isSubadminRoute = request()->routeIs('subadmins.products.*');
                            $createRoute = $isSubadminRoute
                                ? route('subadmins.products.create', ['subadminId' => $adminUser->id])
                                : route('products.create');
                            $vendorListRoute = $isSubadminRoute
                                ? route('subadmins.vendors.index', ['subadminId' => $adminUser->id])
                                : route('admin.vendors.index');
                        @endphp
                        <h1 class="mt-4">Products</h1>
                        <div class="d-flex justify-content-end mb-3">
                            @if($canEditProducts)
                                <a href="{{ $createRoute }}" class="btn btn-primary">Add Product</a>
                            @endif
                        </div>

                        @if(session('success_message'))
                            <div class="alert alert-success">{{ session('success_message') }}</div>
                        @endif

                        <ul class="nav nav-tabs mt-3" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabAllProducts" type="button" role="tab">All Products</button>
                            </li>
                            @if($canModerateProducts)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabPendingApprovals" type="button" role="tab">Pending Approvals</button>
                                </li>
                            @endif
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tabAllProducts" role="tabpanel">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table align-middle" id="productsTable">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Category</th>
                                                        <th>Owner</th>
                                                        <th>Managed By</th>
                                                        <th>Variants Price Range</th>
                                                        <th>Variants</th>
                                                        <th>Total Stock</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="allProductsTableBody">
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
                                                            $editRoute = $isSubadminRoute
                                                                ? route('subadmins.products.edit', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                : route('products.edit', $product->id);
                                                            $deleteRoute = $isSubadminRoute
                                                                ? route('subadmins.products.destroy', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                : route('products.destroy', $product->id);
                                                        @endphp
                                                        @php
                                                            $toggleUrl = $isSubadminRoute
                                                                ? route('subadmins.products.toggle_approval', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                : route('admin.products.toggle_approval', $product->id);
                                                        @endphp
                                                        <tr data-all-product-row="{{ $product->id }}">
                                                            <td>{{ $product->name }}</td>
                                                            <td>{{ $product->category->cname ?? '-' }}</td>
                                                            <td>
                                                                @if((int) $product->vendor_id === 0)
                                                                    <span class="badge bg-primary">Nodemart Store</span>
                                                                @else
                                                                    <a href="{{ $vendorListRoute }}">
                                                                        {{ $product->vendor->shop_name ?? ($product->vendor->name ?? ('Vendor #' . $product->vendor_id)) }}
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>{{ strtoupper((string) ($product->admin_type ?? 'n/a')) }}</td>
                                                            <td>
                                                                @if($minPrice !== null && $maxPrice !== null)
                                                                    ₹{{ number_format((float) $minPrice, 2) }} - ₹{{ number_format((float) $maxPrice, 2) }}
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td title="{{ $variantSummary ?: '-' }}">{{ $activeVariantCount }}</td>
                                                            <td>{{ $totalStock }}</td>
                                                            <td class="product-status-cell">
                                                                <span class="badge {{ (int) $product->status === 1 ? 'bg-success' : ((int) $product->status === 2 ? 'bg-danger' : 'bg-warning text-dark') }} product-status-badge">
                                                                    {{ (int) $product->status === 1 ? 'Approved' : ((int) $product->status === 2 ? 'Rejected' : 'Pending') }}
                                                                </span>
                                                                @if($canModerateProducts)
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-sm btn-outline-secondary ms-2 toggleProductApproval"
                                                                        data-url="{{ $toggleUrl }}"
                                                                        data-product-id="{{ $product->id }}"
                                                                        data-status="{{ (int) $product->status }}"
                                                                    >
                                                                        Toggle
                                                                    </button>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($canEditProducts)
                                                                    <a href="{{ $editRoute }}" class="btn btn-sm btn-success">Edit</a>
                                                                @endif
                                                                @if($canDeleteProducts)
                                                                    <form action="{{ $deleteRoute }}" method="post" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-sm btn-danger delete-btn">Delete</button>
                                                                    </form>
                                                                @endif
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

                            @if($canModerateProducts)
                                <div class="tab-pane fade" id="tabPendingApprovals" role="tabpanel">
                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table align-middle">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Category</th>
                                                            <th>Owner</th>
                                                            <th>Submitted By</th>
                                                            <th>Status</th>
                                                            <th>Moderation</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($pendingProducts as $product)
                                                            @php
                                                                $approveUrl = $isSubadminRoute
                                                                    ? route('subadmins.products.approve', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                    : route('admin.products.approve', $product->id);
                                                                $rejectUrl = $isSubadminRoute
                                                                    ? route('subadmins.products.reject', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                    : route('admin.products.reject', $product->id);
                                                                $pendingEditRoute = $isSubadminRoute
                                                                    ? route('subadmins.products.edit', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                    : route('products.edit', $product->id);
                                                                $pendingDeleteRoute = $isSubadminRoute
                                                                    ? route('subadmins.products.destroy', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                    : route('products.destroy', $product->id);
                                                                $pendingToggleRoute = $isSubadminRoute
                                                                    ? route('subadmins.products.toggle_approval', ['subadminId' => $adminUser->id, 'product' => $product->id])
                                                                    : route('admin.products.toggle_approval', $product->id);
                                                                $pendingMinPrice = $product->attributes->min('selling_price');
                                                                $pendingMaxPrice = $product->attributes->max('selling_price');
                                                                $pendingPriceLabel = ($pendingMinPrice !== null && $pendingMaxPrice !== null)
                                                                    ? ('₹' . number_format((float) $pendingMinPrice, 2) . ' - ₹' . number_format((float) $pendingMaxPrice, 2))
                                                                    : '-';
                                                            @endphp
                                                            <tr
                                                                data-product-row="{{ $product->id }}"
                                                                data-product-name="{{ e($product->name) }}"
                                                                data-product-category="{{ e($product->category->cname ?? '-') }}"
                                                                data-product-owner="{{ e((int) $product->vendor_id === 0 ? 'Nodemart Store' : ($product->vendor->shop_name ?? ($product->vendor->name ?? ('Vendor #' . $product->vendor_id)))) }}"
                                                                data-product-manager="{{ e(strtoupper((string) ($product->admin_type ?? 'n/a'))) }}"
                                                                data-product-price="{{ e($pendingPriceLabel) }}"
                                                                data-edit-url="{{ $pendingEditRoute }}"
                                                                data-delete-url="{{ $pendingDeleteRoute }}"
                                                                data-toggle-url="{{ $pendingToggleRoute }}"
                                                            >
                                                                <td>{{ $product->name }}</td>
                                                                <td>{{ $product->category->cname ?? '-' }}</td>
                                                                <td>
                                                                    @if((int) $product->vendor_id === 0)
                                                                        <span class="badge bg-primary">Nodemart Store</span>
                                                                    @else
                                                                        {{ $product->vendor->shop_name ?? ($product->vendor->name ?? ('Vendor #' . $product->vendor_id)) }}
                                                                    @endif
                                                                </td>
                                                                <td>{{ strtoupper((string) ($product->admin_type ?? 'n/a')) }}</td>
                                                                <td><span class="badge bg-warning text-dark">Pending</span></td>
                                                                <td>
                                                                    <button type="button" class="btn btn-sm btn-success approve-btn" data-url="{{ $approveUrl }}" data-product-id="{{ $product->id }}">Approve</button>
                                                                    <button type="button" class="btn btn-sm btn-danger reject-btn" data-url="{{ $rejectUrl }}" data-product-id="{{ $product->id }}">Reject</button>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr><td colspan="6" class="text-center text-muted">No pending products.</td></tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="mt-3">
                                                {{ $pendingProducts->links() }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{url('/admin/js/scripts.js')}}"></script>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="{{ url('/admin/js/custom.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
        <script>
            document.addEventListener('click', async function (event) {
                const deleteButton = event.target.closest('.delete-btn');
                if (deleteButton) {
                    event.preventDefault();
                    const form = deleteButton.closest('form');
                    const result = await Swal.fire({
                        title: 'Delete product?',
                        text: 'This action cannot be undone.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it'
                    });
                    if (result.isConfirmed) {
                        form.submit();
                    }
                    return;
                }

            });
        </script>
    </body>
</html>
