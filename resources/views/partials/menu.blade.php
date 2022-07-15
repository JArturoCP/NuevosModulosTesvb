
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
            <span>Inicio</span></a>
    </li>

    <hr class="sidebar-divider my-0">
   
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
            aria-expanded="true" aria-controls="collapsePages">
            <i class="fas fa-swatchbook"></i>

            <span>Protocolos</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Investigaciones:</h6>
                <a class="collapse-item" href="{{route('investigacion-actividad.index')}}">Actividades</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-departamento-evidencia.index')}}">Evidencias</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-departamento-productos-esperados.index')}}">Productos</a>
                <a class="collapse-item" href="{{route('investigacion-general-protocolo.index')}}">Protocolos</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-departamento-protprod.index')}}">Protprod</a>
                <h6 class="collapse-header">Administración:</h6>
                <a class="collapse-item" href="{{route('investigador-jefe-de-departamento-aspecto.index')}}">Aspectos</a>
                <a class="collapse-item" href="{{route('investigacion-general-convocatoria.index')}}">Cargar convocatora</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-departamento-comite.index')}}">Comité investigación</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-departamento-informe.index')}}">Informes trimestrales</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-departamento-linea.index')}}">Lineas</a>
                <a class="collapse-item" href="{{route('plan-producto.index')}}">Productos academicos</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-depertamento-resultado.index')}}">Resultados</a>
                <a class="collapse-item" href="{{route('investigacion-jefe-de-departamento-rol.index')}}">Roles</a>
                <a class="collapse-item" href="{{route('investigador-jefe-de-departamento-valor.index')}}">Valores</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider my-0">
    
    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline mt-4">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
