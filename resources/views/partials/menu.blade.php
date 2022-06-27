<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-school"></i>
        </div>
        <div class="sidebar-brand-text mx-3">TESVB </div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="home">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Interface
    </div>
    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="plan-productos">
            <i class="fas fa-file-powerpoint"></i>
            <span>Productos Esperados</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="plan-estrategias">
            <i class="fas fa-chess-knight"></i>
            <span>Estrategias</span></a>
    </li>
   <!--MENU de INVSTIGACION--->
    <li class="nav-item">
        <a class="nav-link" href="{{url("convocatoria_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Cargar Convocatoria</span></a>
    </li>
    <li class="nav-item">
    <a class="nav-link" href="{{url("evidencias_investigacion")}}">
        <i class="fas fa-chess-knight"></i>
        <span>Cargar Evidencias</span></a>
    </li>

    <li class="nav-item">
    <a class="nav-link" href="{{url("protocolosinv_investigacion")}}">
        <i class="fas fa-chess-knight"></i>
        <span>Protocolos Investigadores</span></a>
    </li>
    <li class="nav-item">
    <a class="nav-link" href="{{url("resultados_investigacion")}}">
        <i class="fas fa-chess-knight"></i>
        <span>Resultados</span></a>
    </li>
    <li class="nav-item">
    <a class="nav-link" href="{{url("roles_investigacion")}}">
        <i class="fas fa-chess-knight"></i>
        <span>Roles</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{url("lineas_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Lineas de investigacion</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{url("aspectos_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Aspectos</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{url("protocolos_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Registrar Protocolo</span></a>
    </li>


   <!-- inv_valores-->
    <li class="nav-item">
        <a class="nav-link" href="{{url("valores_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Valores</span></a>
    </li>

   <!-- inv_investigadores-->
   <li class="nav-item">
        <a class="nav-link" href="{{url("investigadores_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Investigadores</span></a>
    </li>

    <!-- inv_actividades-->
       <li class="nav-item">
        <a class="nav-link" href="{{url("actividades_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Actividades</span></a>
    </li>

    <!-- inv_asignaeva-->
    <li class="nav-item">
        <a class="nav-link" href="{{url("asignaeva_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Asignar Evaluacion</span></a>
    </li>

     <!-- Jefes de departamento-->
     <li class="nav-item">
        <a class="nav-link" href="{{url("asignaeva_investigacion")}}">
            <i class="fas fa-chess-knight"></i>
            <span>Asignar Evaluacion</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-cog"></i>
            <span>Jefe de Departamento</span>
        </a>
        <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Custom Components:</h6>
                <a class="collapse-item" href="{{route('informes.index')}}">Crear informes</a>
                {{-- <a class="collapse-item" href="cards.html">Cards</a> --}}
            </div>
        </div>
    </li>




    <!--Termina Menu de investigacion-->

    <!-- Nav Item - Pages Collapse Menu -->

    <!-- Nav Item - Utilities Collapse Menu -->

    <!-- Divider -->

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
