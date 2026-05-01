<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>{{ $isEdit ? 'Edit Product' : 'Add Product' }}</title>
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
        <style>
            .variant-thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
            .table td, .table th { vertical-align: middle; }
        </style>
    </head>
    <body class="sb-nav-fixed">
       @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">@include('inc/sidebar')</div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">{{ $isEdit ? 'Edit Product' : 'Add Product' }}</h1>
                        @php
                            $adminUser = Auth::guard('admin')->user();
                            $isVendorUser = ($adminUser->role ?? null) === 'vendor';
                            $isSubadminRoute = request()->routeIs('subadmins.products.*');
                            $formAction = $isEdit
                                ? ($isSubadminRoute ? route('subadmins.products.update', ['subadminId' => $adminUser->id, 'product' => $product->id]) : route('products.update', $product->id))
                                : ($isSubadminRoute ? route('subadmins.products.store', ['subadminId' => $adminUser->id]) : route('products.store'));
                        @endphp

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="card mb-4">
                            <div class="card-body">
                                <form action="{{ $formAction }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @if($isEdit) @method('PUT') @endif

                                    <ul class="nav nav-tabs" id="productTab" role="tablist">
                                        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#core-tab" type="button">Core</button></li>
                                        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#variants-tab" type="button">Variants</button></li>
                                        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#specs-tab" type="button">Specs</button></li>
                                    </ul>

                                    <div class="tab-content border border-top-0 p-3 mb-3">
                                        <div class="tab-pane fade show active" id="core-tab">
                                            <div class="row g-3">
                                                @unless($isVendorUser)
                                                    <div class="col-md-4">
                                                        <label class="form-label">Vendor</label>
                                                        <select class="form-control" name="vendor_id">
                                                            <option value="0" @selected((string) old('vendor_id', $product->vendor_id ?? 0) === '0')>Nodemart Store</option>
                                                            @foreach($vendors as $vendor)
                                                                @php $ownerId = (int) ($vendor->vendor_id ?: $vendor->id); @endphp
                                                                <option value="{{ $ownerId }}" @selected((string) old('vendor_id', $product->vendor_id ?? 0) === (string) $ownerId)>
                                                                    {{ $vendor->name }} (#{{ $ownerId }})
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @endunless
                                                <div class="col-md-3">
                                                    <label class="form-label">Category</label>
                                                    <select class="form-control" name="cat_id" required>
                                                        <option value="">Select</option>
                                                        @foreach($categories as $category)
                                                            <option value="{{ $category->cat_id }}" @selected((string) old('cat_id', $product->cat_id) === (string) $category->cat_id)>{{ $category->cname }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Brand</label>
                                                    <input type="text" class="form-control" name="brand" value="{{ old('brand', $product->brand) }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Model</label>
                                                    <input type="text" class="form-control" name="model" value="{{ old('model', $product->model) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Product Name</label>
                                                    <input type="text" class="form-control" name="name" value="{{ old('name', $product->name) }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Highlights (one per line)</label>
                                                    <textarea class="form-control" name="highlights" rows="3">{{ old('highlights', is_array($product->highlights ?? null) ? implode(PHP_EOL, $product->highlights) : '') }}</textarea>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">Long Description</label>
                                                    <textarea class="form-control" name="long_description" rows="4">{{ old('long_description', $product->long_description) }}</textarea>
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label">Manufacturer Info</label>
                                                    <textarea class="form-control" name="manufacturer_info" rows="2">{{ old('manufacturer_info', $product->manufacturer_info) }}</textarea>
                                                </div>
                                                <div class="col-md-4"><label class="form-label">Meta Title</label><input type="text" class="form-control" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}"></div>
                                                <div class="col-md-4"><label class="form-label">Meta Description</label><input type="text" class="form-control" name="meta_description" value="{{ old('meta_description', $product->meta_description) }}"></div>
                                                <div class="col-md-4"><label class="form-label">Meta Keywords</label><input type="text" class="form-control" name="meta_keywords" value="{{ old('meta_keywords', $product->meta_keywords) }}"></div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Moderation Status</label>
                                                    @if($isVendorUser)
                                                        <input type="text" class="form-control" value="Pending approval after save" readonly>
                                                    @else
                                                        <input type="text" class="form-control" value="Approved by default for admin/subadmin saves" readonly>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="variants-tab">
                                            <div class="d-flex justify-content-between mb-2">
                                                <h6 class="mb-0">Variant Rows (MRP vs Selling Price)</h6>
                                                <button type="button" class="btn btn-sm btn-primary" id="addVariantRow">Add Row</button>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered" id="variantTable">
                                                    <thead>
                                                        <tr>
                                                            <th>SKU</th><th>Color</th><th>Variant Name</th><th>Image</th><th>MRP</th><th>Selling Price</th><th>Stock</th><th>Status</th><th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php $variants = old('variants', $isEdit ? $product->attributes->toArray() : []); @endphp
                                                        @if(empty($variants))
                                                            @php $variants = [['sku'=>'','color'=>'','variant_name'=>'','mrp'=>'','selling_price'=>'','stock'=>'0','status'=>1]]; @endphp
                                                        @endif
                                                        @foreach($variants as $index => $variant)
                                                            <tr>
                                                                <td><input name="variants[{{ $index }}][sku]" class="form-control" value="{{ $variant['sku'] ?? '' }}" required></td>
                                                                <td><input name="variants[{{ $index }}][color]" class="form-control" value="{{ $variant['color'] ?? '' }}"></td>
                                                                <td><input name="variants[{{ $index }}][variant_name]" class="form-control" value="{{ $variant['variant_name'] ?? '' }}" required></td>
                                                                <td>
                                                                    @if(!empty($variant['variant_image']))
                                                                        <img src="{{ asset('front/images/products/' . $variant['variant_image']) }}" class="variant-thumb mb-1" alt="Variant image">
                                                                    @endif
                                                                    <input type="file" name="variant_images[{{ $index }}]" class="form-control">
                                                                    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant['id'] ?? '' }}">
                                                                </td>
                                                                <td><input type="number" step="0.01" min="0" name="variants[{{ $index }}][mrp]" class="form-control" value="{{ $variant['mrp'] ?? '' }}" required></td>
                                                                <td><input type="number" step="0.01" min="0" name="variants[{{ $index }}][selling_price]" class="form-control" value="{{ $variant['selling_price'] ?? '' }}" required></td>
                                                                <td><input type="number" min="0" name="variants[{{ $index }}][stock]" class="form-control" value="{{ $variant['stock'] ?? 0 }}" required></td>
                                                                <td>
                                                                    <select name="variants[{{ $index }}][status]" class="form-control">
                                                                        <option value="1" @selected((string) ($variant['status'] ?? 1) === '1')>Active</option>
                                                                        <option value="0" @selected((string) ($variant['status'] ?? 1) === '0')>Inactive</option>
                                                                    </select>
                                                                </td>
                                                                <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="specs-tab">
                                            <div class="d-flex justify-content-between mb-2">
                                                <h6 class="mb-0">Technical Specifications</h6>
                                                <button type="button" class="btn btn-sm btn-primary" id="addSpecRow">Add Row</button>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered" id="specTable">
                                                    <thead><tr><th>Group</th><th>Key</th><th>Value</th><th></th></tr></thead>
                                                    <tbody>
                                                        @php $specs = old('specifications', $isEdit ? $product->specifications->toArray() : []); @endphp
                                                        @if(empty($specs))
                                                            @php $specs = [['spec_group'=>'General','spec_key'=>'','spec_value'=>'']]; @endphp
                                                        @endif
                                                        @foreach($specs as $index => $spec)
                                                            <tr>
                                                                <td><input name="specifications[{{ $index }}][spec_group]" class="form-control" value="{{ $spec['spec_group'] ?? '' }}"></td>
                                                                <td><input name="specifications[{{ $index }}][spec_key]" class="form-control" value="{{ $spec['spec_key'] ?? '' }}"></td>
                                                                <td><input name="specifications[{{ $index }}][spec_value]" class="form-control" value="{{ $spec['spec_value'] ?? '' }}"></td>
                                                                <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Update Product' : 'Save Product' }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{url('/admin/js/scripts.js')}}"></script>
        <script>
            (function () {
                const variantTableBody = document.querySelector('#variantTable tbody');
                const specTableBody = document.querySelector('#specTable tbody');

                function nextIndex(tableBody, key) {
                    const names = [...tableBody.querySelectorAll('input,select')]
                        .map((el) => el.name)
                        .filter((name) => name && name.startsWith(key + '['));
                    let max = -1;
                    names.forEach((name) => {
                        const match = name.match(/\[(\d+)\]/);
                        if (match) max = Math.max(max, Number(match[1]));
                    });
                    return max + 1;
                }

                document.getElementById('addVariantRow').addEventListener('click', function () {
                    const i = nextIndex(variantTableBody, 'variants');
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td><input name="variants[${i}][sku]" class="form-control" required></td>
                        <td><input name="variants[${i}][color]" class="form-control"></td>
                        <td><input name="variants[${i}][variant_name]" class="form-control" required></td>
                        <td><input type="file" name="variant_images[${i}]" class="form-control"></td>
                        <td><input type="number" step="0.01" min="0" name="variants[${i}][mrp]" class="form-control" required></td>
                        <td><input type="number" step="0.01" min="0" name="variants[${i}][selling_price]" class="form-control" required></td>
                        <td><input type="number" min="0" name="variants[${i}][stock]" class="form-control" value="0" required></td>
                        <td>
                            <select name="variants[${i}][status]" class="form-control">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </td>
                        <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
                    `;
                    variantTableBody.appendChild(row);
                });

                document.getElementById('addSpecRow').addEventListener('click', function () {
                    const i = nextIndex(specTableBody, 'specifications');
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td><input name="specifications[${i}][spec_group]" class="form-control" value="General"></td>
                        <td><input name="specifications[${i}][spec_key]" class="form-control"></td>
                        <td><input name="specifications[${i}][spec_value]" class="form-control"></td>
                        <td><button type="button" class="btn btn-sm btn-danger remove-row">X</button></td>
                    `;
                    specTableBody.appendChild(row);
                });

                document.addEventListener('click', function (event) {
                    if (!event.target.classList.contains('remove-row')) return;
                    const row = event.target.closest('tr');
                    const body = row.parentElement;
                    if (body.children.length > 1) {
                        row.remove();
                    }
                });
            })();
        </script>
    </body>
</html>
