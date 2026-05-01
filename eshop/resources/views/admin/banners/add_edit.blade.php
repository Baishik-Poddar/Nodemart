<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>{{ $isEdit ? 'Edit Banner' : 'Add Banner' }}</title>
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
                        <h1 class="mt-4">{{ $isEdit ? 'Edit Banner' : 'Add Banner' }}</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('display_home')}}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('banners.index') }}">Banners</a></li>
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
                                <i class="fas fa-images me-1"></i>
                                {{ $isEdit ? 'Update Banner' : 'Create Banner' }}
                            </div>
                            <div class="card-body">
                                <form action="{{ $isEdit ? route('banners.update', $banner->id) : route('banners.store') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @if($isEdit) @method('PUT') @endif

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Banner Image {{ $isEdit ? '' : '*' }}</label>
                                            <input type="file" name="banner_image" class="form-control" accept="image/*" {{ $isEdit ? '' : 'required' }}>
                                            @if($isEdit && $banner->banner_image)
                                                <small class="text-muted d-block mt-1">Current: {{ $banner->banner_image }}</small>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Banner Type</label>
                                            <select name="banner_type" class="form-select">
                                                <option value="Slider" {{ old('banner_type', $banner->banner_type ?? 'Slider') === 'Slider' ? 'selected' : '' }}>Slider</option>
                                                <option value="Fix" {{ old('banner_type', $banner->banner_type ?? 'Slider') === 'Fix' ? 'selected' : '' }}>Fix</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Title</label>
                                            <input type="text" name="banner_title" class="form-control" value="{{ old('banner_title', $banner->banner_title) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Link</label>
                                            <input type="text" name="banner_link" class="form-control" value="{{ old('banner_link', $banner->banner_link) }}">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Alt Text</label>
                                        <input type="text" name="banner_alt" class="form-control" value="{{ old('banner_alt', $banner->banner_alt) }}">
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="1" {{ (string) old('status', (int) $banner->status) === '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ (string) old('status', (int) $banner->status) === '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fas fa-save me-2"></i>{{ $isEdit ? 'Update Banner' : 'Save Banner' }}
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

