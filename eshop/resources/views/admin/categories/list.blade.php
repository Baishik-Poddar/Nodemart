<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>List Category</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .cat-desc-cell {
                max-width: 240px;
                white-space: normal;
                word-break: break-word;
                vertical-align: top;
            }
            .cat-parent-cell {
                min-width: 140px;
            }
            .cat-image-cell {
                width: 76px;
                min-width: 76px;
            }
            .cat-image-thumb {
                width: 60px;
                height: 60px;
                object-fit: cover;
                border-radius: 6px;
                display: block;
            }
            .cat-image-empty {
                width: 60px;
                height: 60px;
            }
            .status-cell {
                min-width: 170px;
            }
            .switch {
                position: relative;
                display: inline-block;
                width: 40px;
                height: 20px;
                vertical-align: middle;
            }
            .switch input {
                opacity: 0;
                width: 0;
                height: 0;
            }
            .slider {
                position: absolute;
                cursor: pointer;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: #ccc;
                border-radius: 20px;
                transition: 0.3s;
            }
            .slider:before {
                position: absolute;
                content: "";
                height: 14px;
                width: 14px;
                left: 3px;
                bottom: 3px;
                background-color: #fff;
                border-radius: 50%;
                transition: 0.3s;
            }
            .switch input:checked + .slider {
                background-color: #28a745;
            }
            .switch input:checked + .slider:before {
                transform: translateX(20px);
            }
            .status-label {
                margin-left: 8px;
                font-weight: 600;
                vertical-align: middle;
            }
        </style>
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
                        @php
                            $adminUser = Auth::guard('admin')->user();
                            $canEditCategories = $adminUser->isSuperadmin() || $adminUser->hasPermission('categories', 'edit');
                            $canDeleteCategories = $adminUser->isSuperadmin() || $adminUser->hasPermission('categories', 'full');
                        @endphp
                        <h1 class="mt-4">List Category</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Categories</li>
                        </ol>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Categories</h4>
                            @if($canEditCategories)
                                <a href="{{ route('addcat') }}" class="btn btn-primary">Add Category</a>
                            @endif
                        </div>

                        <div class="card mb-4">
                            <div class="card-body">
                                @if(session('success') || session('success_message'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') ?? session('success_message') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Category Name</th>
                                                <th>Parent Category</th>
                                                <th>Category Description</th>
                                                <th>Image</th>
                                                <th>URL</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($cats as $c)
                                            <tr>
                                                <td>{{ $c->cat_id }}</td>
                                                <td>{{ $c->cname }}</td>
                                                <td class="cat-parent-cell">{{ $c->parent_id ? ($c->parent->cname ?? 'None') : 'None' }}</td>
                                                <td class="cat-desc-cell">{{ $c->cdes }}</td>
                                                <td class="cat-image-cell">
                                                    @if(!empty($c->cimage))
                                                        <img src="{{ asset('category_img/' . $c->cimage) }}" alt="{{ $c->cname }}" class="cat-image-thumb">
                                                    @else
                                                        <div class="cat-image-empty"></div>
                                                    @endif
                                                </td>
                                                <td>{{ $c->curl }}</td>
                                                <td class="status-cell">
                                                    @if($canEditCategories)
                                                        <label class="switch">
                                                            <input
                                                                type="checkbox"
                                                                class="toggle-status"
                                                                data-id="{{ $c->cat_id }}"
                                                                {{ $c->status ? 'checked' : '' }}
                                                            >
                                                            <span class="slider"></span>
                                                        </label>
                                                    @endif
                                                    <span class="status-label {{ $c->status ? 'text-success' : 'text-danger' }}">
                                                        {{ $c->status ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($canEditCategories)
                                                        <a href="{{ route('editcat', ['eid' => $c->cat_id]) }}" class="btn btn-success btn-sm me-2">Edit</a>
                                                    @endif
                                                    @if($canDeleteCategories)
                                                        <a href="{{ route('delcat', ['did' => $c->cat_id]) }}" class="btn btn-danger btn-sm delete-category-btn">Delete</a>
                                                    @endif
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{url('/admin/js/scripts.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="{{url('/admin/js/datatables-simple-demo.js')}}"></script>
        <script>
            document.addEventListener('change', async function (event) {
                if (!event.target.classList.contains('toggle-status')) {
                    return;
                }

                const checkbox = event.target;
                const categoryId = checkbox.dataset.id;
                const statusLabel = checkbox.closest('td').querySelector('.status-label');
                const previousState = !checkbox.checked;

                checkbox.disabled = true;

                try {
                    const response = await fetch("{{ route('category.toggle.status') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ id: categoryId })
                    });

                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    const data = await response.json();
                    if (!data.success) {
                        throw new Error('Toggle failed');
                    }

                    statusLabel.textContent = data.status_label;
                    statusLabel.classList.toggle('text-success', data.status === 1);
                    statusLabel.classList.toggle('text-danger', data.status === 0);
                    checkbox.checked = data.status === 1;
                } catch (error) {
                    checkbox.checked = previousState;
                    await Swal.fire({
                        title: 'Update failed',
                        text: 'Unable to update status right now.',
                        icon: 'error'
                    });
                } finally {
                    checkbox.disabled = false;
                }
            });

            document.addEventListener('click', async function (event) {
                const deleteButton = event.target.closest('.delete-category-btn');
                if (!deleteButton) {
                    return;
                }

                event.preventDefault();
                const result = await Swal.fire({
                    title: 'Delete category?',
                    text: 'This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it',
                    cancelButtonText: 'Cancel'
                });

                if (result.isConfirmed) {
                    window.location.href = deleteButton.getAttribute('href');
                }
            });
        </script>
    </body>
</html>
