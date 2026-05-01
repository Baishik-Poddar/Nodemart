<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>ADD Category</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
       @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                @include('inc/sidebar')
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">ADD Category</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('display_home')}}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Categories</li>
                        </ol>
                    
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-plus me-1"></i>
                                Create New Category
                            </div>
                            <div class="card-body">
                                <form action="{{route('insertcat')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <h5 class="mb-3 text-primary">Basic Information</h5>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Parent Category</label>
                                            <select name="parent_id" class="form-select">
                                                <option value="">None (Top Level Category)</option>
                                                @if(isset($categories))
                                                    @foreach($categories as $cat)
                                                        <option value="{{ $cat->cat_id }}">{{ $cat->cname }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Category Name *</label>
                                            <input type="text" name="cname" class="form-control" placeholder="e.g., Microcontrollers" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Category URL (Slug) *</label>
                                            <input type="text" name="curl" class="form-control" placeholder="e.g., microcontrollers" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Discount (%)</label>
                                            <input type="number" step="0.01" name="discount" class="form-control" value="0.00">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Category Description</label>
                                        <textarea name="cdes" class="form-control" rows="3" placeholder="Technical overview of the category..."></textarea>
                                    </div>

                                    <h5 class="mt-4 mb-3 text-primary">Media & Documents</h5>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Category Image (Icon/Banner)</label>
                                            <input type="file" name="cimage" class="form-control" accept="image/*">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Reference Document</label>
                                            <input type="file" name="reference_doc" class="form-control" accept=".pdf,.doc,.docx,.txt">
                                        </div>
                                    </div>

                                    <h5 class="mt-4 mb-3 text-primary">SEO Configuration</h5>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Meta Title</label>
                                            <input type="text" name="meta_title" class="form-control" placeholder="e.g., Buy Development Boards Online">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Meta Keywords</label>
                                            <input type="text" name="meta_keywords" class="form-control" placeholder="e.g., Nodemart, arduino, esp32, sensors">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="2" placeholder="Search engine description..."></textarea>
                                    </div>

                                    <h5 class="mt-4 mb-3 text-primary">Visibility</h5>
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Show in Mega Menu?</label>
                                            <select name="menu_status" class="form-select">
                                                <option value="1">Yes (Show in Menu)</option>
                                                <option value="0">No (Hide from Menu)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Category Status</label>
                                            <select name="status" class="form-select">
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="text-end">
                                        <button type="submit" name="save" class="btn btn-primary btn-lg"><i class="fas fa-save me-2"></i>Save Category</button>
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
        <script src="{{url('/admin/js/datatables-simple-demo.js')}}"></script>
    </body>
</html>
