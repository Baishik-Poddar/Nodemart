<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>{{ $isEdit ? 'Edit Brand' : 'Add Brand' }}</title>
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
                        <h1 class="mt-4">{{ $isEdit ? 'Edit Brand' : 'Add Brand' }}</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('display_home')}}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('brands.index') }}">Brands</a></li>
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
                                <i class="fas fa-tag me-1"></i>
                                {{ $isEdit ? 'Update Brand' : 'Create Brand' }}
                            </div>
                            <div class="card-body">
                                <form action="{{ $isEdit ? route('brands.update', $brand->id) : route('brands.store') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @if($isEdit) @method('PUT') @endif

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Brand Name *</label>
                                            <input type="text" name="brand_name" class="form-control" value="{{ old('brand_name', $brand->brand_name) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Brand URL *</label>
                                            <input type="text" name="brand_url" class="form-control" value="{{ old('brand_url', $brand->brand_url) }}" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Description</label>
                                        <textarea name="brand_description" class="form-control" rows="3">{{ old('brand_description', $brand->brand_description) }}</textarea>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Brand Image</label>
                                            <input type="file" name="brand_image" class="form-control" accept="image/*">
                                            @if($isEdit && $brand->brand_image)
                                                <small class="text-muted d-block mt-1">Current: {{ $brand->brand_image }}</small>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Brand Logo</label>
                                            <input type="file" name="brand_logo" class="form-control" accept="image/*">
                                            @if($isEdit && $brand->brand_logo)
                                                <small class="text-muted d-block mt-1">Current: {{ $brand->brand_logo }}</small>
                                            @endif
                                        </div>
                                    </div>

                                    <h5 class="mt-4 mb-3 text-primary">SEO</h5>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Meta Title</label>
                                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $brand->meta_title) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Meta Keywords</label>
                                            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $brand->meta_keywords) }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $brand->meta_description) }}</textarea>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="1" {{ (string) old('status', (int) $brand->status) === '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ (string) old('status', (int) $brand->status) === '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>{{ $isEdit ? 'Update Brand' : 'Save Brand' }}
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
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    </body>
</html>

