
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="home">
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
                <!-- <a class="collapse-item" href="{{route('investigacion-g-actividad.index')}}">Actividades</a> -->
                <!--<a class="collapse-item" href="{{route('investigacion-jd-evidencia.index')}}">Evidencias</a> -->
                <!--@role('comite')-->
                <a class="collapse-item" href="{{route('investigacion-r-evaluacionprot.evaluacionProtocolo')}}">Evaluación de Protocolos</a>
                <!--@endrole-->



                {{--@if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('comite'))--}}
                    <a class="collapse-item" href="{{route('investigacion-g-protocolo.index')}}">Protocolos</a>
                {{--@endif--}}


                <!--@role('admin')-->
                <a class="collapse-item" href="{{route('investigacion-jd-asignacionprot.index')}}">Asignación de Protocolos</a>

                <!-- <a class="collapse-item" href="{{route('investigacion-g-protprod.index')}}">Protprod</a> -->
                <h6 class="collapse-header">Administración:</h6>
                <a class="collapse-item" href="{{route('investigacion-jd-productose.index')}}">Productos</a>

                <a class="collapse-item" href="{{route('investigacion-jd-aspecto.index')}}">Aspectos</a>
                <a class="collapse-item" href="{{route('investigacion-jd-valor.index')}}">Valores</a>
                <a class="collapse-item" href="{{route('investigacion-jd-resultado.index')}}">Resultados</a>
                <a class="collapse-item" href="{{route('investigacion-jd-linea.index')}}">Lineas de Investigación</a>
                <a class="collapse-item" href="{{route('investigacion-jd-productose.index')}}">Productos Esperados</a>
                <a class="collapse-item" href="{{route('investigacion-g-convocatoria.index')}}">Cargar Convocatora</a>
                <a class="collapse-item" href="{{route('investigacion-jd-comite.index')}}">Comité de Investigación</a>

                <a class="collapse-item" href="{{route('investigacion-jd-convenios.index')}}">Convenios/Vinculación</a>

               {{-- <a class="collapse-item" href="{{route('instituciones-jd-instituciones.index')}}">Instituciones Externas</a>--}}
                <!--@endrole-->
                {{--<a class="collapse-item" href="{{route('investigacion-jd-informe.index')}}">Informes Trimestrales</a>--}}
                {{--<a class="collapse-item" href="{{route('investigacion-jd-rol.index')}}">Roles</a>--}}

            </div>
        </div>
    </li>

    <hr class="sidebar-divider my-0">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline mt-4">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
