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
    <script src="{{ asset('assets/js/artisan.js') }}"></script>
    @stack('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body id="page-top">

    {{-- Header --}}
    @include('support/layouts.partials.header')

    <div id="wrapper">
        {{-- Sidebar --}}
        @include('support/layouts.partials.sidebar')

        <div id="content-wrapper">
            <div class="container-fluid">
                {{-- Breadcrumbs --}}
                @yield('breadcrumbs')

                {{-- Page Content --}}
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('support/layouts.partials.footer')
        </div>
    </div>

    {{-- Scroll-to-top --}}
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    {{-- Scripts --}}
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('assets/js/sb-admin.min.js') }}"></script>
    <script src="{{ asset('assets/js/datatables-demo.js') }}"></script>

    @stack('scripts')
</body>

</html>