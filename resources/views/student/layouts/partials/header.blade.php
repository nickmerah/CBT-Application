<nav class="navbar navbar-expand navbar-dark bg-dark static-top">
    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="57" height="67">
    &nbsp;
    <a class="navbar-brand mr-1" href="{{ url('/') }}">
        COMMAND SCHOOLS CBT: {{ Auth::guard('web')->user()->school->name }}
    </a>

    <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0"></form>

    <b class="text-white">Welcome! {{ Auth::user()->last_name }} {{ Auth::user()->first_name }}, {{ Auth::user()->registration_no }} </b>

    <ul class="navbar-nav ml-auto ml-md-0">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-toggle="dropdown">
                <i class="fas fa-user-circle fa-fw"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
            </div>
        </li>
    </ul>
</nav>