<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Vendors</title>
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
                            $vendorRole = \App\Models\AdminsRole::query()
                                ->where('subadmin_id', $adminUser->id)
                                ->where('module', 'vendors')
                                ->first();
                            $canEditVendors = $adminUser->isSuperadmin() || (bool) ($vendorRole && ($vendorRole->edit_access || $vendorRole->full_access));
                            $canModerateVendors = $adminUser->isSuperadmin() || (bool) ($vendorRole && $vendorRole->full_access);
                            $canFullVendors = $canModerateVendors;
                            $isSubadminRoute = request()->routeIs('subadmins.vendors.*');
                            $applicationStatusRoute = $isSubadminRoute
                                ? route('subadmins.vendor_applications.status', ['subadminId' => $adminUser->id, 'applicationId' => '__ID__'])
                                : route('admin.vendor_applications.status', ['applicationId' => '__ID__']);
                        @endphp
                        <h1 class="mt-4">Vendors</h1>
                        @if($canFullVendors)
                            <a class="btn btn-primary btn-sm mb-2" href="{{ $isSubadminRoute ? route('subadmins.vendors.create', ['subadminId' => $adminUser->id]) : route('admin.vendors.create') }}">Add Vendor</a>
                        @endif

                        @if(session('success_message'))
                            <div class="alert alert-success">{{ session('success_message') }}</div>
                        @endif

                        <ul class="nav nav-tabs mt-3" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabVendors" type="button" role="tab">Vendor Accounts</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabApplications" type="button" role="tab">Applications</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tabVendors" role="tabpanel">
                                <div class="card my-4">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Vendor ID</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($vendors as $vendor)
                                                        <tr>
                                                            <td>{{ $vendor->id }}</td>
                                                            <td>{{ $vendor->name }}</td>
                                                            <td>{{ $vendor->email }}</td>
                                                            <td>{{ $vendor->vendor_id }}</td>
                                                            <td>
                                                                <span class="badge {{ $vendor->status ? 'bg-success' : 'bg-warning text-dark' }}">
                                                                    {{ $vendor->status ? 'Approved' : 'Pending/Suspended' }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @if($canModerateVendors)
                                                                    <button
                                                                        class="btn btn-sm {{ $vendor->status ? 'btn-danger' : 'btn-success' }} updateVendorStatus"
                                                                        data-vendor-id="{{ $vendor->id }}"
                                                                        data-status="{{ $vendor->status ? 1 : 0 }}"
                                                                        data-url="{{ $isSubadminRoute ? route('subadmins.vendors.toggle_status', ['subadminId' => $adminUser->id, 'vendorId' => $vendor->id]) : route('admin.vendors.toggle_status', $vendor->id) }}"
                                                                    >
                                                                        {{ $vendor->status ? 'Suspend' : 'Approve' }}
                                                                    </button>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="mt-3">
                                            {{ $vendors->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tabApplications" role="tabpanel">
                                <div class="card my-4">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Mobile</th>
                                                        <th>Shop Name</th>
                                                        <th>Shop Contact</th>
                                                        <th>Shop Address</th>
                                                        <th>GST Number</th>
                                                        <th>PAN Number</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($applications as $app)
                                                        <tr>
                                                            <td>{{ $app->id }}</td>
                                                            <td>{{ $app->name }}</td>
                                                            <td>{{ $app->email }}</td>
                                                            <td>{{ $app->mobile }}</td>
                                                            <td>{{ $app->shop_name ?: '-' }}</td>
                                                            <td>{{ $app->shop_contact ?: '-' }}</td>
                                                            <td>{{ $app->shop_address ?: '-' }}</td>
                                                            <td>{{ $app->gst_number ?: '-' }}</td>
                                                            <td>{{ $app->pan_number ?: '-' }}</td>
                                                            <td>
                                                                <span class="badge {{ (int) $app->status === 1 ? 'bg-success' : ((int) $app->status === 2 ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                                    {{ (int) $app->status === 1 ? 'Approved' : ((int) $app->status === 2 ? 'Rejected' : 'Pending') }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @if($canModerateVendors)
                                                                    <form method="post" action="{{ str_replace('__ID__', (string) $app->id, $applicationStatusRoute) }}" class="d-inline">
                                                                        @csrf
                                                                        <input type="hidden" name="status" value="1">
                                                                        <button class="btn btn-sm btn-success" type="submit">Approve</button>
                                                                    </form>
                                                                    <form method="post" action="{{ str_replace('__ID__', (string) $app->id, $applicationStatusRoute) }}" class="d-inline">
                                                                        @csrf
                                                                        <input type="hidden" name="status" value="2">
                                                                        <button class="btn btn-sm btn-danger" type="submit">Reject</button>
                                                                    </form>
                                                                    <form method="post" action="{{ str_replace('__ID__', (string) $app->id, $applicationStatusRoute) }}" class="d-inline">
                                                                        @csrf
                                                                        <input type="hidden" name="status" value="0">
                                                                        <button class="btn btn-sm btn-outline-secondary" type="submit">Set Pending</button>
                                                                    </form>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="mt-3">
                                            {{ $applications->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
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
    </body>
</html>

