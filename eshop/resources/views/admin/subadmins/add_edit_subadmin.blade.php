<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Admin Management | {{$title}}</title>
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

                        <div class="card mb-4 border-primary">
                            <div class="card-header">{{$title}}</div>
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
                            <form name="subadminForm" id="subadminForm" action="{{ url('admin/add-edit-subadmin/request') }}" method="post" enctype="multipart/form-data">
                                @csrf

                                @if(!empty($subadmindata['id']))
                                    <input type="hidden" name="id" value="{{ $subadmindata['id'] }}">
                                @endif

                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email"  class="form-control" id="email" name="email" placeholder="Enter Email" 
                                            @if(!empty($subadmindata['email'])) style="background-color: #ccc" value="{{ $subadmindata['email'] }}" readonly @endif>
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
                                    </div>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" 
                                            @if(!empty($subadmindata['name'])) value="{{ $subadmindata['name'] }}" @endif>
                                    </div>

                                    <div class="mb-3">
                                        <label for="mobile" class="form-label">Mobile</label>
                                        <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile" 
                                            @if(!empty($subadmindata['mobile'])) value="{{ $subadmindata['mobile'] }}" @endif>
                                    </div>

                                    <div class="mb-3">
                                        <label for="image" class="form-label">Image</label>
                                        <input type="file" class="form-control" name="image" id="image" accept="image/*">
                                        
                                        @if(!empty($subadmindata['image']))
                                            <div class="mt-2">
                                                <a target="_blank" href="{{ url('admin/photos/'.$subadmindata['image']) }}">View Photo</a>
                                                <input type="hidden" name="current_image" value="{{ $subadmindata['image'] }}">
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
