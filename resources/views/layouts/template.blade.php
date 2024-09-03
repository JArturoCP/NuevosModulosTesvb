<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>TESVB</title>
    {{--<link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
          rel="stylesheet">--}}
    <link href="{{asset('libs/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    {{--<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">--}}
    <link href="{{asset('css/sb-admin-2.min.css')}}" rel="stylesheet">
    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/features/">
    <link href="{{asset('css/date_picker.css')}}" rel="stylesheet">

    <script src="{{mix('/js/app.js')}}" type="text/javascript"></script>
    <script src="{{asset('libs/bootstrap/js/bootstrap.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/sb-admin-2.min.js')}}" type="text/javascript"></script>
    {{--<script src="{{asset('libs/jquery/jquery.js')}}" type="text/javascript"></script>--}}
    <script src="{{asset('js/toast.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/sweetalert.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/jquery_dataTables.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/dataTablesbootstrap.js')}}" type="text/javascript"></script>
  {{-- <script src="{{asset('js/bootstrap_select.js')}}" type="text/javascript"></script>--}}
    <script src="{{asset('js/autocomplete.js')}}" type="text/javascript"></script>
    <script src="{{asset('js/date_picker.js')}}" type="text/javascript"></script>
    @yield('css')
    @yield('load_var_js')
</head>
<style>
    /* Asegura que el nombre del usuario se muestre en una sola línea */
    .navbar-nav .nav-link.text-truncate {
        white-space: nowrap; /* Evita el salto de línea */
        overflow: hidden; /* Oculta el texto que se desborda */
        text-overflow: ellipsis; /* Muestra "..." si el texto es demasiado largo */
        max-width: 400px; /* Ajusta el ancho máximo según sea necesario */
        margin-left: -20px;
    }

    /* Asegura que el dropdown se alinee correctamente */
    .dropdown-menu {
        min-width: 250px; /* Ajusta el ancho mínimo del menú desplegable si es necesario */
    }

    /* Asegura que el texto dentro del dropdown no se recorte */
    .dropdown-item {
        white-space: nowrap;
    }
</style>
<body id="page-top">
<div id="wrapper">
    @include("partials.menu")
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <a class="navbar-brand brand-logo mr-5" href="#"><img src="{{asset("images/2.png")}}" class="img1" alt=""
                                                                      style="width:800px;  height:65px;"/></a>
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                <ul class="navbar-nav ml-auto">
                    <!-- Dropdown User Menu -->
                    <li class="nav-item dropdown no-arrow">
                        <a id="navbarDropdown"
                           class="nav-link dropdown-toggle text-truncate"
                           href="#"
                           role="button"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false"
                           style="color: #62636b; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-align: right; margin-left: -40%;">
                            <!-- Nombre del Usuario -->
                            {{ Auth::user()->name }}
                        </a>

                        <!-- Dropdown Menu -->
                        <div class="dropdown-menu dropdown-menu-right shadow-sm animated--fade-in" aria-labelledby="navbarDropdown">
                            <!-- Opción de Salida -->
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> {{ __('Salir') }}
                            </a>
                            <!-- Formulario de Logout -->
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>


            </nav>
            <div class="container-fluid">
                <div>
                    <h1 class="h3 mb-0 text-gray-800"></h1>
                </div>
                <div class="main-panel">
                    <div class="content-wrapper">
                        <div class="row">
                            <div class="col-md-12 grid-margin">
                                <div class="row">
                                    <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                                        <main class="py-4">
                                            @yield('content')
                                        </main>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Tesvb 2021</span>
                </div>
            </div>
        </footer>
    </div>
</div>
{!! Toastr::message() !!}
<script type="text/javascript">
    $(document).ready(function (){
        $('.datepicker').datepicker({
            format: 'yyyy/mm/dd',
            uiLibrary: 'bootstrap5'
        });
    })
</script>
<script>
    $(document).on('show.bs.modal', '.modal', function () {
        var zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function () {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    }).on('hidden.bs.modal', '.modal', function () {
        $('.modal:visible').length && $(document.body).addClass('modal-open');
    });


</script>
@stack("scripts")


</body>

</html>
