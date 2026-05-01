<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Admin Management | Update Roles & Permissions</title>
        <!-- Font Awesome CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{ url('/admin/css/styles.css') }}" rel="stylesheet" />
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
                        <h1 class="mt-4">SubAdmin Management</h1>

                        <div class="card mb-4">
                            {{-- Dynamic Title based on subadmin name --}}
                            <div class="card-header">
                                Update <strong>{{ $subadmin['name'] }}</strong> Subadmin's Roles & Permissions
                            </div>

                            {{-- Alert Messages --}}
                            @if(Session::has('error_message'))
                            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                                <strong>Error: </strong> {{ Session::get('error_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                <strong>Success: </strong> {{ Session::get('success_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endif

                            {{-- Permission Logic for all modules --}}
                            @php
                                $viewCategories = $editCategories = $fullCategories = "";
                                $viewProducts = $editProducts = $fullProducts = "";
                                $viewOrders = $editOrders = $fullOrders = "";
                                $viewUsers = $editUsers = $fullUsers = "";
                            @endphp

                            @if(!empty($subadminRoles))
                                @foreach($subadminRoles as $role)
                                    @if($role['module']=="categories")
                                        @php
                                            $viewCategories = $role['view_access'] == 1 ? "checked" : "";
                                            $editCategories = $role['edit_access'] == 1 ? "checked" : "";
                                            $fullCategories = $role['full_access'] == 1 ? "checked" : "";
                                        @endphp
                                    @elseif($role['module']=="products")
                                        @php
                                            $viewProducts = $role['view_access'] == 1 ? "checked" : "";
                                            $editProducts = $role['edit_access'] == 1 ? "checked" : "";
                                            $fullProducts = $role['full_access'] == 1 ? "checked" : "";
                                        @endphp
                                    @elseif($role['module']=="orders")
                                        @php
                                            $viewOrders = $role['view_access'] == 1 ? "checked" : "";
                                            $editOrders = $role['edit_access'] == 1 ? "checked" : "";
                                            $fullOrders = $role['full_access'] == 1 ? "checked" : "";
                                        @endphp
                                    @elseif($role['module']=="users")
                                        @php
                                            $viewUsers = $role['view_access'] == 1 ? "checked" : "";
                                            $editUsers = $role['edit_access'] == 1 ? "checked" : "";
                                            $fullUsers = $role['full_access'] == 1 ? "checked" : "";
                                        @endphp
                                    @endif
                                @endforeach
                            @endif

                            <form name="subadminForm" id="subadminForm" action="{{ url('admin/update-role/request/') }}" method="post">
                                @csrf
                                <input type="hidden" name="subadmin_id" value="{{ $id }}">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        @foreach($modules as $module)
                                            @php
                                                // Fetch permissions for the current module
                                                $viewAccess = $editAccess = $fullAccess = "";
                                                foreach($subadminRoles as $role) {
                                                    if ($role['module'] == $module) {
                                                        $viewAccess = $role['view_access'] == 1 ? "checked" : "";
                                                        $editAccess = $role['edit_access'] == 1 ? "checked" : "";
                                                        $fullAccess = $role['full_access'] == 1 ? "checked" : "";
                                                        break;
                                                    }
                                                }
                                            @endphp

                                            <div class="form-group mb-3">
                                                <label><strong>{{ ucwords(str_replace('_', ' ', $module)) }}:</strong></label>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="{{ $module }}[view]" value="1" {{ $viewAccess }}>
                                                    <label class="form-check-label">View Access</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="{{ $module }}[edit]" value="1" {{ $editAccess }}>
                                                    <label class="form-check-label">View/Edit Access</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" name="{{ $module }}[full]" value="1" {{ $fullAccess }}>
                                                    <label class="form-check-label">Full Access</label>
                                                </div>
                                            </div>
                                            <hr>
                                        @endforeach
                                    </div>

                                    <div class="card-footer text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Save Changes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ url('/admin/js/scripts.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
         {{-- jQuery CDN  --}}
        <script src="{{ url('/admin/js/jquery-3.7.1.min.js') }}"></script>
        {{-- Custon JS --}}
        <script src="{{ url('/admin/js/custom.js') }}"></script>
    </body>
</html>
