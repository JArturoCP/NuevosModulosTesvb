@extends('layouts.template_reg')
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Entrar</title>
    <link href="{{asset('css/app.css')}}" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center" style="margin-top: 50px">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-block bg-login-image"><img height="500px" width="500px"
                                                                                    src="images/tec_ed.png"></div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">Bienvenido!</h1>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="form-group ">
                                            <div class="form-group">
                                                <input id="email" type="email" placeholder="Correo Electronico"
                                                       class="form-control form-control-user @error('email') is-invalid @enderror"
                                                       name="email" value="{{ old('email') }}" required
                                                       autocomplete="email" autofocus>
                                                @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="form-group">
                                                <input id="password" type="password" placeholder="Contraseña"
                                                       class="form-control form-control-user @error('password') is-invalid @enderror"
                                                       name="password" required autocomplete="current-password">

                                                @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-md-6 offset-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="remember"
                                                           id="remember" {{ old('remember') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="remember">
                                                        {{ __('Recordarme') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center" style="margin-bottom: 5px">
                                            <button type="submit" class="btn btn-primary btn-user btn-block" style="align-items: center">
                                                {{ __('Entrar') }}
                                            </button>
                                        </div>
                                        @if (Route::has('register'))
                                            <div class="text-center">
                                                <a class="btn btn-primary btn-user btn-block"
                                                   href="{{ route('register') }}">{{ __('Crear Nueva Cuenta') }}</a>
                                            </div>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
