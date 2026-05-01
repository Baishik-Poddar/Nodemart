<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Admin Management | Update Permissions</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="{{ url('/admin/css/styles.css') }}" rel="stylesheet" />
    </head>
    <body class="sb-nav-fixed">
        @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">@include('inc/sidebar')</div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">SubAdmin Permissions</h1>
                        <div class="card mb-4">
                            <div class="card-header">
                                Update <strong>{{ $subadmin['name'] }}</strong> permissions
                            </div>
                            <div class="card-body">
                                @if(Session::has('error_message'))
                                    <div class="alert alert-danger">{{ Session::get('error_message') }}</div>
                                @endif
                                @if(Session::has('success_message'))
                                    <div class="alert alert-success">{{ Session::get('success_message') }}</div>
                                @endif

                                @php
                                    $existingPermissions = [];
                                    foreach ($subadminRoles as $role) {
                                        $existingPermissions[$role['module']] = [
                                            'view' => (int) $role['view_access'] === 1,
                                            'edit' => (int) $role['edit_access'] === 1,
                                            'full' => (int) $role['full_access'] === 1,
                                        ];
                                    }
                                @endphp

                                <form action="{{ url('admin/update-role/request/') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="subadmin_id" value="{{ $id }}">
                                    <div class="table-responsive">
                                        <table class="table table-bordered align-middle">
                                            <thead>
                                                <tr>
                                                    <th>Module</th>
                                                    <th>View Access</th>
                                                    <th>Edit Access</th>
                                                    <th>Full Access</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($modules as $module)
                                                    @php
                                                        $modulePermission = $existingPermissions[$module] ?? ['view' => false, 'edit' => false, 'full' => false];
                                                    @endphp
                                                    <tr>
                                                        <td>{{ ucwords($module) }}</td>
                                                        <td>
                                                            <input type="checkbox" name="{{ $module }}[view]" value="1" {{ $modulePermission['view'] ? 'checked' : '' }}>
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="{{ $module }}[edit]" value="1" {{ $modulePermission['edit'] ? 'checked' : '' }}>
                                                        </td>
                                                        <td>
                                                            <input type="checkbox" name="{{ $module }}[full]" value="1" {{ $modulePermission['full'] ? 'checked' : '' }}>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Save Changes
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
    </body>
</html>
