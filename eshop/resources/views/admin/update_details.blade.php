<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Admin Management | Update Personal Details</title>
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
                        <h1 class="mt-4">Admin Management</h1>

                        <div class="card mb-4 border-primary">
                            <div class="card-header">Update Personal Details</div>
                            {{-- Error message --}}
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

                            @foreach($errors->all() as $error)
                            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                                <strong>Error!</strong> {!! $error !!}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            @endforeach

                            {{-- Form begin --}}
                            <form method="POST" action="{{route('admin.updatedetails.request')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email address</label>
                                        <div class="input-group">
                                            <input
                                                type="email"
                                                class="form-control"
                                                id="email"
                                                name="email"
                                                value="{{Auth::guard('admin')->user()->email}}"
                                                @readonly(true)
                                                aria-describedby="emailHelp"
                                            />
                                            <button class="btn btn-danger" type="button" aria-label="email action">...</button>
                                        </div>
                                        <div id="emailHelp" class="form-text">Never share your login email with anyone else.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Name</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="name" name="name" 
                                              value="{{Auth::guard('admin')->user()->name}}"/>
                                            <button class="btn btn-danger" type="button" aria-label="name action">...</button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">Contact No.</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="mobile" name="mobile"
                                             value="{{Auth::guard('admin')->user()->mobile}}" />
                                            <button class="btn btn-danger" type="button" aria-label="mobile action">...</button>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                        @if(!empty(Auth::guard('admin')->user()->image))
                                            <div id="profileImageBlock">
                                                <a target="_blank" href="{{ url('admin/photos/'.Auth::guard('admin')->user()->image) }}">View</a> |
                                                <input type="hidden" name="current_image" value="{{ Auth::guard('admin')->user()->image }}">
                                                <a href="javascript:void(0);" id="deleteProfileImage" data-admin-id="{{ Auth::guard('admin')->user()->id }}" class="text-danger">Delete</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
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
