<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Template Login</title>
  <!-- plugins:css -->
  
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'Laravel') }}</title>

<!-- Scripts -->
<script src="{{ asset('js/app.js') }}" defer></script>

<!-- Fonts -->
<link rel="dns-prefetch" href="//fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

<!-- Styles -->
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
  
</head>
<body>
    
        <div class="container-scroller">
            <!-- partial:partials/_navbar.html -->
            <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
                <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                    <a class="navbar-brand brand-logo mr-5" href="# "><img src="images/1.png" class="img1" alt="Tesvb" style="width:1720px; height:50px;"/></a>
               
                </div>
                <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">

                   
                    <ul class="navbar-nav navbar-nav-right">
                   
                            <li class="nav-item nav-profile dropdown">
                                    <div >
                                        <ul class="navbar-nav ml-auto">
                                                <!-- Authentication Links -->
                                                @guest
                                                        @if (Route::has('login'))
                                                                <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('login') }}">{{ __('Entrar') }}</a>
                                                            </li>
                                                        @endif
                                                        <br>
                                                        @if (Route::has('register'))
                                                            <li class="nav-item">
                                                                <a class="nav-link" href="{{ route('register') }}">{{ __('Registrar') }}</a>
                                                            </li>
                                                        @endif
                                                        @else
                                                        <li class="nav-item dropdown">
                                                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                                                {{ Auth::user()->name }}
                                                            </a>

                                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                                                <a class="dropdown-item" href="{{ route('logout') }}"
                                                                onclick="event.preventDefault();
                                                                                document.getElementById('logout-form').submit();">
                                                                    {{ __('Logout') }}
                                                                </a>

                                                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                                    @csrf
                                                                </form>
                                                            </div>
                                                        </li>
                                                        
                                                @endguest
                                        </ul>   
                                    </div>
                            </li>
                            </div>
            </nav>
            <main class="py-4">
            @yield('content')
        </main>
            <footer class="footer">  
                    <div class="media-container-row mbr-white" style="font-family:Roboto,'Opens Sans', sans-serif">
                            <div class="col-sm-6 copyright">
                            <img class="tec_ed" src="images/tec_ed.png"  >   
                          
                            <strong class="mbr-texto mbr-fonts-style display-7" style=" color:white">Institucion</strong>
                                <p class="mbr-texto_2 mbr-fonts-style display-7" style=" color:white" >Tecnológico de Estudios Superiores Valle de Bravo | Gobierno Del Estado De México    </p>   <br><br>
                            
                                <strong class="mbr-texto mbr-fonts-style display-7" style=" color:white"> Dirección</strong>
                                
                            <p class="mbr-texto_2 mbr-fonts-style display-7" style=" color:white">Km. 30, Carretera Federal Monumento Valle de Bravo, San Antonio de la Laguna, 51200 Valle de Bravo, Méx.<p><br>
                            
                            
                                <p class="mbr-texto_3 mbr-fonts-style display-7" style=" color:white">Algunos Derechos Reservados 2011 Gobierno del Estado de México | Dudas y comentarios Webmaster</p>
                                 </div>
                        </div>
                    </div>
             </footer> 
            <!-- main-panel ends -->
            </div>  
        </div>
        
               

                
                
</body>

</html>

