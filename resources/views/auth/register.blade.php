<!DOCTYPE html>
<html lang="es">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Registrar usuario</title>
  <link href="{{asset('css/app.css')}}" rel="stylesheet">
</head>

<body>
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card shadow-2-strong" style="border-radius: 1rem;">

                    <div class="card-head mt-5 text-center">
                        <img src="images/tesvb.jpg" class="img1" alt="Tesvb" style="width:50%; height:50%;"/>
                    </div>

                    <div class="card-body">
                        <h4 class="font-weight-light text-center mb-4">Ingresa los datos</h4>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="form-group row">
                                <label for="name" class="col-md-4 col-form-label text-md-right" style="margin-bottom: 10px">{{ __('Nombre') }} <small class="text-danger">*</small></label>

                                <div class="col-md-7">
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="email" class="col-md-4 col-form-label text-md-right" style="margin-bottom: 10px">{{ __('Correo Electrónico') }}<small class="text-danger">*</small></label>

                                <div class="col-md-7">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password" class="col-md-4 col-form-label text-md-right" style="margin-bottom: 10px">{{ __('Contraseña') }}<small class="text-danger">*</small></label>

                                <div class="col-md-7">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" style="margin-bottom: 10px">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirmar Contraseña') }}<small class="text-danger">*</small></label>

                                <div class="col-md-7">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="form-group col-11">
                                    <button type="submit" class=" m-2 col-12 btn btn-primary">
                                        {{ __('Regístrate') }}
                                    </button>
                            </div>

                            <p class="text-center mt-2">
                                <span>¿Ya tienes una cuenta?</span>
                                            <a href="{{ route('login') }}">
                                    <span>Inicia sesión</span>
                                </a>
                            </p>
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
