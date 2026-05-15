<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <!-- Font Awesome CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
        <a href="{{route('display_home')}}"></a>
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
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{route('display_home')}}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Tables</li>
                        </ol>

                        @if(session('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success_message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Vendor Moderation Summary
                            </div>
                            <div class="card-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-3">
                                        <div class="card border-warning h-100">
                                            <div class="card-body">
                                                <div class="text-muted small">Total Pending</div>
                                                <div class="fs-4 fw-bold">{{ $totalPendingProducts }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-success h-100">
                                            <div class="card-body">
                                                <div class="text-muted small">Total Approved</div>
                                                <div class="fs-4 fw-bold">{{ $totalApprovedProducts }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-danger h-100">
                                            <div class="card-body">
                                                <div class="text-muted small">Total Rejected</div>
                                                <div class="fs-4 fw-bold">{{ $totalRejectedProducts }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-primary h-100">
                                            <div class="card-body">
                                                <div class="text-muted small">Nodemart Store (Pending/Approved)</div>
                                                <div class="fs-6 fw-bold">{{ $platformPendingCount }} / {{ $platformApprovedCount }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped align-middle">
                                        <thead>
                                            <tr>
                                                <th>Vendor</th>
                                                <th>Vendor ID</th>
                                                <th>Pending</th>
                                                <th>Approved</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($vendorProductSummary as $row)
                                                <tr>
                                                    <td>{{ $row->vendor->name ?? ('Vendor #' . $row->vendor_id) }}</td>
                                                    <td>{{ $row->vendor_id }}</td>
                                                    <td><span class="badge bg-warning text-dark">{{ $row->pending_count }}</span></td>
                                                    <td><span class="badge bg-success">{{ $row->approved_count }}</span></td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">No vendor product summary data found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        @include('admin.partials.staff-password-reset-section', [
                            'staffSubadminPasswordResets' => $staffSubadminPasswordResets,
                            'staffVendorPasswordResets' => $staffVendorPasswordResets,
                            'staffPasswordResetStats' => $staffPasswordResetStats,
                        ])
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{url("/admin/js/scripts.js")}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="{{url("/admmin/js/datatables-simple-demo.js")}}"></script>
    </body>
</html>
