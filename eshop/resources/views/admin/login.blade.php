<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>{{ $loginTitle ?? 'Admin Login' }} — Nodemart</title>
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
                                <h3 class="text-center font-weight-light my-4">{{ $loginTitle ?? 'Staff / Admin login' }}</h3>
                                <p class="text-center text-muted small mb-0">Manage categories and products</p>
                            </div>
                            <div class="card-body">
                                {{-- Error msg below --}}
                                @if(session('msg'))
                                    <div class="alert alert-danger">{{ session('msg') }}</div>
                                @endif
                                @foreach($errors->all() as $e)
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> {{ $e }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                @endforeach
                                <form method="POST" action="{{ route($loginActionRoute ?? 'admin.login.post') }}">
                                    @csrf
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="email" type="email" placeholder="name@example.com" autocomplete="username"
                                            value="{{ old('email', $rememberedEmail ?? '') }}" />
                                        <label>Email address</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="password" type="password" placeholder="Password" autocomplete="current-password"
                                            value="{{ old('password', $rememberedPassword ?? '') }}" />
                                        <label>Password</label>
                                    </div>
                                    @if($rememberCookies ?? true)
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1"
                                                @checked(old('remember', $rememberChecked ?? false)) />
                                            <label class="form-check-label" for="remember">Remember Me</label>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <button type="submit" class="btn btn-primary">Sign in</button>
                                    </div>
                                </form>
                                @if(($role ?? '') === 'subadmin')
                                    <p class="small text-center mt-3 mb-0">
                                        <a href="{{ route('subadmin.forgot_password') }}">Forgot password?</a>
                                    </p>
                                @elseif(($role ?? '') === 'vendor')
                                    <p class="small text-center mt-3 mb-0">
                                        <a href="{{ route('vendor.forgot_password') }}">Forgot password?</a>
                                    </p>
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
