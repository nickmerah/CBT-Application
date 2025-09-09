<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'DCSS CBT :: Student Dashboard')</title>


    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/jquery.js') }}"></script>

    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>


    <link href="{{ asset('assets/font-awesome/css/font-awesome.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        var saveAnswerUrl = "{{ route('saveanswer') }}";
        var base_url = "{{ url('/') }}";
        var setIndividualTimeUrl = "{{ route('setindividualtime') }}";
        var csrfToken = "{{ csrf_token() }}";
    </script>
    <script src="{{ asset('assets/js/artisan.js') }}"></script>
</head>

<body id="page-top">

    <nav class="navbar navbar-expand navbar-dark bg-dark static-top">

        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="57" height="67"> &nbsp;
        <a class="navbar-brand mr-1" href="{{ url('/') }}">
            COMMAND SCHOOLS CBT: {{ Auth::guard('web')->user()->school->name }}
        </a>



        <!-- Navbar Search -->
        <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
            <div class="input-group">

                <div class="input-group-append">

                </div>
            </div>
        </form>



        <!-- Navbar --> <b style="color:#FFF">Welcome! {{ Auth::user()->last_name }} {{ Auth::user()->first_name }} - {{ Auth::user()->registration_no }} </b>

        <ul class="navbar-nav ml-auto ml-md-0">


            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="applicant" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-user-circle fa-fw"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">


                    <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
                </div>
            </li>
        </ul>

    </nav>