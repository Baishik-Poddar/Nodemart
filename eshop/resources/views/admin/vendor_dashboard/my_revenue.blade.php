<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>My Revenue</title>
    <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
@include('inc/top')
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">@include('inc/vendor_sidebar')</div>
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">My Revenue</h1>
                <div class="row g-3 my-3">
                    <div class="col-md-4"><div class="card"><div class="card-body"><h6>Total Sales</h6><h4>{{ number_format($totalSales, 2) }}</h4></div></div></div>
                    <div class="col-md-4"><div class="card"><div class="card-body"><h6>Commission Deducted</h6><h4>{{ number_format($commissionDeducted, 2) }}</h4></div></div></div>
                    <div class="col-md-4"><div class="card"><div class="card-body"><h6>Net Payout</h6><h4>{{ number_format($netPayout, 2) }}</h4></div></div></div>
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>
