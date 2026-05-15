@php
    $adminUser = Auth::guard('admin')->user();
    $isSuperadmin = $adminUser?->isSuperadmin();
    $canVendorResets = $isSuperadmin || $adminUser?->hasAnyModuleAccess('vendors');
@endphp

@if($isSuperadmin || $canVendorResets)
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-key me-1"></i>
        Password reset requests
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            @if($isSuperadmin)
                <div class="col-md-3">
                    <div class="card border-warning h-100">
                        <div class="card-body">
                            <div class="text-muted small">Pending (Subadmins)</div>
                            <div class="fs-4 fw-bold">{{ $staffPasswordResetStats['subadmin_pending'] }}</div>
                        </div>
                    </div>
                </div>
            @endif
            @if($canVendorResets)
                <div class="col-md-3">
                    <div class="card border-primary h-100">
                        <div class="card-body">
                            <div class="text-muted small">Pending (Vendors)</div>
                            <div class="fs-4 fw-bold">{{ $staffPasswordResetStats['vendor_pending'] }}</div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-md-3">
                <div class="card border-success h-100">
                    <div class="card-body">
                        <div class="text-muted small">Completed (7 days)</div>
                        <div class="fs-4 fw-bold">{{ $staffPasswordResetStats['completed_week'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($isSuperadmin && $staffSubadminPasswordResets->isNotEmpty())
            <h5 class="mb-3">Subadmin requests</h5>
            <div class="table-responsive mb-4">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Requested</th>
                            <th>Manage</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($staffSubadminPasswordResets as $row)
                            <tr>
                                <td>{{ $row->admin?->name }}</td>
                                <td>{{ $row->email }}</td>
                                <td>{{ $row->created_at?->format('M j, Y g:i A') }}</td>
                                <td>
                                    <a href="{{ url('admin/add-edit-subadmin/'.$row->admin_id) }}" class="btn btn-sm btn-outline-primary">Set password</a>
                                </td>
                                <td class="text-end">
                                    <form class="d-inline" method="POST" action="{{ route('admin.staff_password_reset_requests.complete', $row) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                    </form>
                                    <form class="d-inline" method="POST" action="{{ route('admin.staff_password_reset_requests.dismiss', $row) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Dismiss this request?');">Dismiss</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif($isSuperadmin)
            <p class="text-muted small mb-4">No pending subadmin password reset requests.</p>
        @endif

        @if($canVendorResets)
            <h5 class="mb-3">Vendor requests</h5>
            @if($staffVendorPasswordResets->isEmpty())
                <p class="text-muted small">No pending vendor password reset requests.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Requested</th>
                                <th>Manage</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($staffVendorPasswordResets as $row)
                                <tr>
                                    <td>{{ $row->admin?->name }}</td>
                                    <td>{{ $row->email }}</td>
                                    <td>{{ $row->created_at?->format('M j, Y g:i A') }}</td>
                                    <td>
                                        @if($isSuperadmin)
                                            <a href="{{ route('admin.vendors.index') }}" class="btn btn-sm btn-outline-primary">Vendors list</a>
                                        @else
                                            <a href="{{ route('subadmins.vendors.index', ['subadminId' => $adminUser->id]) }}" class="btn btn-sm btn-outline-primary">Vendors list</a>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <form class="d-inline" method="POST" action="{{ route('admin.staff_password_reset_requests.complete', $row) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Complete</button>
                                        </form>
                                        <form class="d-inline" method="POST" action="{{ route('admin.staff_password_reset_requests.dismiss', $row) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary" onclick="return confirm('Dismiss this request?');">Dismiss</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
</div>
@endif
