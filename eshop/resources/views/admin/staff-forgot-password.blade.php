<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>{{ $title }} — Nodemart</title>
    <link href="{{ url('admin/css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="bg-dark">
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">{{ $title }}</h3>
                                <p class="text-center text-muted small mb-0">Enter your account email. A superadmin or authorized manager will reset your access.</p>
                            </div>
                            <div class="card-body">
                                @if(session('status'))
                                    <div class="alert alert-success">{{ session('status') }}</div>
                                @endif
                                @foreach($errors->all() as $e)
                                    <div class="alert alert-danger">{{ $e }}</div>
                                @endforeach
                                <form method="POST" action="{{ $formAction }}">
                                    @csrf
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="email" type="email" placeholder="name@example.com" value="{{ old('email') }}" required autocomplete="username" />
                                        <label>Email address</label>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <button type="submit" class="btn btn-primary">Submit request</button>
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer text-center py-3">
                                @if($role === 'subadmin')
                                    <a class="small" href="{{ route('subadmin.login') }}">← Back to subadmin login</a>
                                @else
                                    <a class="small" href="{{ route('vendor.login') }}">← Back to vendor login</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
