<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'DCSS CBT :: Administrator Dashboard')</title>

    {{-- Styles --}}
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin.css') }}" rel="stylesheet">

    {{-- Custom Scripts --}}
    <script src="{{ asset('assets/js/jquery.js') }}"></script>

    <script>
        var base_url = "{{ config('app.url') }}";
    </script>
    @stack('styles')
</head>

<body id="page-top">


    <nav class="navbar navbar-expand navbar-dark bg-dark static-top">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="57" height="67">
        &nbsp;
        <a class="navbar-brand mr-1" href="{{ url('/support') }}">
            DIRECTORATE OF COMMAND SCHOOL SERVICES CBT
        </a>

        <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0"></form>

        <b class="text-white">Welcome! Guest</b>

        <ul class="navbar-nav ml-auto ml-md-0">
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-toggle="dropdown">
                    <i class="fas fa-user-circle fa-fw"></i>
                </a>

            </li>
        </ul>
    </nav>
    <div id="wrapper">


        <div id="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card text-black bg-default o-hidden h-100">
                            <div class="card-body">
                                <div class="card-body-icon">
                                    <i class="fas fa-fw fa-comments"></i>
                                </div>
                                <div class="mr-5"><strong>Error</strong></div>
                            </div>
                            <a class="card-footer text-black clearfix small z-1" href="{{ url('/') }}">
                                <span class="float-left">You session had expired, Kindly click here to login again and continue</span>
                            </a>
                        </div>
                    </div>
                </div>

                <br>


            </div>



        </div>
    </div>
    <div class="sticky-footer">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>&copy; {{ now()->year }} Directorate of Command Schools Services</span>
            </div>
        </div>
    </div>

</body>

</html>