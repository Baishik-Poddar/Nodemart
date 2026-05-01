<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>{{ $isEdit ? 'Edit Coupon' : 'Add Coupon' }}</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    </head>
    <body class="sb-nav-fixed">
        @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">@include('inc/sidebar')</div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">{{ $isEdit ? 'Edit Coupon' : 'Add Coupon' }}</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('display_home')}}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('coupons.index') }}">Coupons</a></li>
                            <li class="breadcrumb-item active">{{ $isEdit ? 'Edit' : 'Add' }}</li>
                        </ol>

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
                            <div class="card-header">
                                <i class="fas fa-ticket-alt me-1"></i>
                                {{ $isEdit ? 'Update Coupon' : 'Create Coupon' }}
                            </div>
                            <div class="card-body">
                                <form action="{{ $isEdit ? route('coupons.update', $coupon->id) : route('coupons.store') }}" method="post">
                                    @csrf
                                    @if($isEdit) @method('PUT') @endif

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Vendor ID (0 = Global)</label>
                                            <input type="number" name="vendor_id" class="form-control" value="{{ old('vendor_id', $coupon->vendor_id ?? 0) }}" min="0">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Option</label>
                                            <select name="coupon_option" class="form-select">
                                                <option value="Manual" {{ old('coupon_option', $coupon->coupon_option ?? 'Manual') === 'Manual' ? 'selected' : '' }}>Manual</option>
                                                <option value="Automatic" {{ old('coupon_option', $coupon->coupon_option ?? 'Manual') === 'Automatic' ? 'selected' : '' }}>Automatic</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Code *</label>
                                            <input type="text" name="coupon_code" class="form-control" value="{{ old('coupon_code', $coupon->coupon_code) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Coupon Type</label>
                                            <select name="coupon_type" class="form-select">
                                                <option value="Single" {{ old('coupon_type', $coupon->coupon_type ?? 'Single') === 'Single' ? 'selected' : '' }}>Single</option>
                                                <option value="Multiple" {{ old('coupon_type', $coupon->coupon_type ?? 'Single') === 'Multiple' ? 'selected' : '' }}>Multiple</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Amount Type</label>
                                            <select name="amount_type" class="form-select">
                                                <option value="Percentage" {{ old('amount_type', $coupon->amount_type ?? 'Percentage') === 'Percentage' ? 'selected' : '' }}>Percentage</option>
                                                <option value="Fixed" {{ old('amount_type', $coupon->amount_type ?? 'Percentage') === 'Fixed' ? 'selected' : '' }}>Fixed</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Amount *</label>
                                            <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $coupon->amount ?? 0) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Categories (IDs)</label>
                                            <textarea name="categories_raw" class="form-control" rows="2" placeholder="Comma-separated category IDs">{{ old('categories_raw', is_array($coupon->categories ?? null) ? implode(',', $coupon->categories) : '') }}</textarea>
                                            <small class="text-muted">Saved as JSON array in `coupons.categories`.</small>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Users (IDs)</label>
                                            <textarea name="users_raw" class="form-control" rows="2" placeholder="Comma-separated user IDs">{{ old('users_raw', is_array($coupon->users ?? null) ? implode(',', $coupon->users) : '') }}</textarea>
                                            <small class="text-muted">Saved as JSON array in `coupons.users`.</small>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Expiry Date</label>
                                            <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $coupon->expiry_date ? $coupon->expiry_date->format('Y-m-d') : '') }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="1" {{ (string) old('status', (int) $coupon->status) === '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ (string) old('status', (int) $coupon->status) === '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>{{ $isEdit ? 'Update Coupon' : 'Save Coupon' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{url('/admin/js/scripts.js')}}"></script>
        <script>
            // Convert comma-separated textareas into array inputs for validation.
            (function () {
                const form = document.querySelector('form');
                if (!form) return;

                form.addEventListener('submit', function () {
                    const categoriesRaw = form.querySelector('[name="categories_raw"]');
                    const usersRaw = form.querySelector('[name="users_raw"]');

                    const parse = (value) => (value || '')
                        .split(',')
                        .map(s => s.trim())
                        .filter(Boolean);

                    const categories = parse(categoriesRaw?.value);
                    const users = parse(usersRaw?.value);

                    categories.forEach((val) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'categories[]';
                        input.value = val;
                        form.appendChild(input);
                    });
                    users.forEach((val) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'users[]';
                        input.value = val;
                        form.appendChild(input);
                    });
                }, { once: true });
            })();
        </script>
    </body>
</html>

