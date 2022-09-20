<!DOCTYPE html>
<html lang="es">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Iniciar sesión</title>
  <link href="{{asset('css/app.css')}}" rel="stylesheet">
</head>

<body>
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-12 col-md-8 col-lg-6 col-xl-4">
                <div class="card shadow-2-strong" style="border-radius: 1rem;">

                    <div class="card-head mt-5 text-center">
                        <img src="images/tesvb.jpg" class="img1" alt="Tesvb" style="width:50%; height:50%;"/>
                    </div>
                    
                    <div class="card-body">
                        <h4 class="font-weight-light text-center mb-4">Iniciar sesión</h6>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group">
                                <label for="email" class="col-form-label text-md-right">{{ __('Correo Electronico') }} <small class="text-danger">*</small></label>

                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password" class="col-form-label text-md-right">{{ __('Contraseña') }} <small class="text-danger">*</small></label>

                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                @if (Route::has('password.request'))
                                <p class="text-center mt-2">
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('¿Olvidaste tu contraseña?') }}
                                    </a>
                                </p>
                            @endif
                            </div>
                            <!-- <div class="form-group mx-2">
                                <input class="" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                <label class="form-check-label" for="remember">
                                    {{ __('Recordarme') }}
                                </label>

                            </div> -->

                            <div class="form-group col-11">
                                <button type="submit" class=" m-2 col-12 btn btn-primary">
                                    {{ __('Login') }}
                                </button>
                            </div>

                            <div class="form-group ">
                                <p class="text-center mt-2">
                                    <span>¿No tiene cuenta?</span>
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Crea una cuenta') }}</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer mt-auto mb-0 bg-light">
        <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
            Algunos Derechos Reservados 2011 Gobierno del Estado de México | Dudas y comentarios Webmaster | Direccion: Km. 30, Carretera Federal Monumento Valle de Bravo, San Antonio de la Laguna, 51200 Valle de Bravo, Méx.
        </div>
    </footer>
</body>

</html>