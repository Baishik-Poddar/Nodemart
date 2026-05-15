<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login — Nodemart</title>

    <link href="{{ url('admin/css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="bg-primary">

<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">

                <div class="row justify-content-center">
                    <div class="col-lg-5">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">Login</h3>
                            </div>

                            <div class="card-body">

                                <!-- ERROR MESSAGE -->
                                @if(session('msg'))
                                    <div class="alert alert-danger">
                                        {{ session('msg') }}
                                    </div>
                                @endif

                                @if(session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <!-- LOGIN FORM -->
                                <form method="POST" action="{{ route('login_check') }}">
                                    @csrf

                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="email" type="email" placeholder="name@example.com" required />
                                        <label>Email address</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input class="form-control" name="pass" type="password" placeholder="Password" required />
                                        <label>Password</label>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <button type="submit" class="btn btn-primary">Login</button>
                                    </div>

                                </form>
                            </div>

                            <div class="card-footer text-center py-3">
                                <div class="small">
                                    <a href="{{ route('store.home') }}">← Back to store</a>
                                    <span class="text-muted"> · </span>
                                    <a href="{{ route('password.request') }}">Forgot password?</a>
                                    <span class="text-muted"> · </span>
                                    <a href="{{ url('/reg') }}">Need an account? Sign up!</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <div id="layoutAuthentication_footer">
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">

                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">
                        Nodemart &copy; {{ date('Y') }}
                    </div>

                    <div>
                        <a href="#">Privacy Policy</a>
                        &middot;
                        <a href="#">Terms & Conditions</a>
                    </div>
                </div>

            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{url('admin/js/scripts.js') }}"></script>

</body>
</html>