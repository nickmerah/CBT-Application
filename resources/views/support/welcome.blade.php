<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title> DCSS CBT .:: Home</title>

    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <link href="{{ asset('assets/css/sb-admin.css') }}" rel="stylesheet">

</head>

<body class="bg-light">
    <br>

    <div class="container">
        <div class="card card-login mx-auto mt-3">
            <div align="center"><br><img src="{{ asset('assets/images/logo.png') }}" alt="" width="77" height="87"> <br><strong>DIRECTORATE OF COMMAND SCHOOL SERVICES</strong><br></div>
            <br>
            <div class="card-header" align="center"><strong>COMPUTER BASED TEST </strong>- <strong>ADMIN</strong></div>
            <div class="card-body">

                <form action="{{ route('support.login') }}" method="post" accept-charset="utf-8">
                    @csrf
                    <input type="hidden" name="actionflag" value="login" />
                    <div class="form-group"> <label for="inputEmail">Username</label>
                        <div class="form-label-group">
                            <input type="text" id="csUsername" name="username" class="form-control" placeholder="Enter Username" required="required" autofocus="autofocus" value="" autocomplete="off">
                            @error('username')
                            <span style="color:red;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    <div class="form-group"> <label for="inputEmail">Passkey</label>
                        <div class="form-label-group">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter Passkey" required="required" autofocus="autofocus" value="">
                            @error('password')
                            <span style="color:red;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button class="btn btn-primary btn-block" type="submit" name="action"> Admin Login
                        <i class="mdi-content-send right"></i>
                    </button>

            </div>
            <div align="center" style="font-size:12px; font-weight:bold; margin-bottom:20px;">
                &copy; {{ now()->year }} Directorate of Command Schools Services
            </div>
        </div>

</body>

</html>