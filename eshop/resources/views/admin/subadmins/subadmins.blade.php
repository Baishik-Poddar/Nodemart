<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Admin Management | Subadmins</title>
        <!-- Font Awesome CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{ url('/admin/css/styles.css') }}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .subadmins-card {
                border: 1px solid #d8dee5;
                border-radius: 8px;
            }
            .subadmins-card .card-header {
                background: #f7f8fa;
                border-bottom: 1px solid #dee2e6;
                font-weight: 600;
            }
            .subadmins-table thead th {
                font-weight: 600;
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
                        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                            <h1 class="mb-0">Admin Management</h1>
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('display_home') }}">Home</a></li>
                                <li class="breadcrumb-item active">Subadmins</li>
                            </ol>
                        </div>
                        @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                <strong>Success: </strong> {{ Session::get('success_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="card subadmins-card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span>Subadmins</span>
                                <a href="{{ url('admin/add-edit-subadmin') }}" class="btn btn-primary btn-sm">
                                    Add Sub Admin
                                </a>
                            </div>

                            <div class="card-body pt-3">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle mb-0 subadmins-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="8%">ID</th>
                                                <th width="22%">Name</th>
                                                <th width="22%">Mobile</th>
                                                <th width="32%">Email</th>
                                                <th width="16%">Status</th>
                                                <th width="9%">Edit</th>
                                                <th width="11%">Delete</th>
                                                <th width="22%">Role</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($subadmins as $subadmin)
                                                <tr>
                                                    <td>{{ $subadmin->id }}</td>
                                                    <td>{{ $subadmin->name }}</td>
                                                    <td>{{ $subadmin->mobile }}</td>
                                                    <td>{{ $subadmin->email }}</td>
                                                    <td>
                                                        <a class="updateSubadminStatus d-inline-flex align-items-center text-decoration-none" 
                                                        data-subadmin_id="{{ $subadmin->id }}" 
                                                        data-status="{{ $subadmin->status == 1 ? 'Active' : 'Inactive' }}"
                                                        href="javascript:void(0)"
                                                        style="transition: all 0.3s ease;">
                                                            
                                                            @if($subadmin->status == 1)
                                                                <span class="status-icon-wrapper me-2" style="font-size: 1.5rem; color: #3f6ed3; filter: drop-shadow(0 0 5px rgba(63, 110, 211, 0.4));">
                                                                    <i class="fas fa-toggle-on"></i>
                                                                </span>
                                                                <span class="badge rounded-pill" style="background: rgba(63, 110, 211, 0.1); color: #3f6ed3; border: 1px solid #3f6ed3;">Active</span>
                                                            @else
                                                                <span class="status-icon-wrapper me-2" style="font-size: 1.5rem; color: #adb5bd;">
                                                                    <i class="fas fa-toggle-off"></i>
                                                                </span>
                                                                <span class="badge rounded-pill bg-light text-muted border">Inactive</span>
                                                            @endif
                                                        </a>
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ url('admin/add-edit-subadmin/'.$subadmin->id) }}" class="text-primary">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center">
                                                        <a class="text-danger" title="Delete Subadmin" href="{{ url('admin/delete-subadmin', $subadmin->id) }}">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-center">
                                                        <a class="text-primary" title="Set Permissions for Sub-admin" href="{{ url('admin/update-role', $subadmin->id) }}">
                                                            <i class="fas fa-unlock"></i>
                                                        </a>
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
        <script src="{{ url('/admin/js/scripts.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="{{ url('admin/js/custom.js') }}"></script>
    </body>
</html>
