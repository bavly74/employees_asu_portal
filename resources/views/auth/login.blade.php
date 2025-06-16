<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard Login</title>

    <!-- Styles -->
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>

<body style="background-color: #eee">
    <div id="app">
        <div class="container">
            <div class="row">
                <div class="col-md-12"
                    style="display: flex;justify-content:center;position:absolute;left:50%;top:50%;transform:translate(-50% , -50%)">
                    <div class="card card-signin my-5 col-lg-4">
                        <div class="card-body">
                            <img src="{{ asset('/storage/' . app('settings')->logo) }}" style="margin: auto;display:block;width:50%">
                            <h2 style="margin-bottom: 22px" class="text-center">@lang('lang.Welcome to ASU alumni Portal')</h2>
                            <form class="form-signin" method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="form-label-group">
                                    <input type="email" id="inputEmail" class="form-control" placeholder="Email address"
                                        required name="email">
                                    <label for="inputEmail">Email address</label>
                                    @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-label-group">
                                    <input type="password" id="inputPassword" class="form-control"
                                        placeholder="Password" required name="password">
                                    <label for="inputPassword">Password</label>
                                    @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button class="btn btn-lg btn-primary btn-block text-uppercase" type="submit">Log
                                    in</button>
                                <span>If You don't have an account <a href="{{ route('student.register') }}">Register</a></span>
                                <hr class="my-4">
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>


    </div>

</body>

</html>