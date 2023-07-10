<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{url('home')}}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="sidebar-brand-text mx-3">TESVB</div>
    </a>
    <hr class="sidebar-divider my-0">
    <li class="nav-item active">
        <a class="nav-link" href="{{url('home')}}">
            <i class="fas fa-home"></i>
            <span>Inicio</span></a>
    </li>
    @can('Ver-Plan_Producto')
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Catalogos
    </div>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProductos"
           aria-expanded="true" aria-controls="collapseProductos">
            <i class="fas fa-layer-group"></i>
            <span>Administrador</span>
        </a>
        <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            <div class="bg-white py-2 collapse-inner rounded">
               {{-- <h6 class="collapse-header">Custom Components:</h6>--}}
                <a class="collapse-item" href="{{url('plan-productos')}}">Productos Esperados</a>

            </div>
                <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                    <a class="collapse-item" href="{{url('factores')}}">Factores</a>
                </div>
        </div>
        <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" style="text-align: center" href="{{url('ejes')}}">Ejes</a>

            </div>
        </div>
        @endcan
    </li>
<<<<<<< HEAD
    <li class="nav-item">
        <a class="nav-link" href="">
            <i class="fas fa-fw fa-table"></i>
            <span>Fechas</span></a>
    </li>
=======

        <hr class="sidebar-divider">
        <div class="sidebar-heading">
           Fechas
        </div>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseNoLaborables"
               aria-expanded="true" aria-controls="collapseProductos">
                <i class="fas fa-layer-group"></i>
                <span>Regsitro de Fechas</span>
            </a>
            <div id="collapseNoLaborables" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
                <div class="bg-white py-2 collapse-inner rounded">
                    {{-- <h6 class="collapse-header">Custom Components:</h6>--}}
                    <a class="collapse-item" href="{{url('plan-dias-no-laborale')}}">Dias No Laborables</a>

                </div>
                <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                    <a class="collapse-item" href="{{url('fecha_calificacion')}}">Pase de Calificaciones</a>
                </div>
            </div>
            <div id="collapseNoLaborables" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" style="text-align: center" href="{{url('dias_vacaciones')}}">Vacaciones</a>

                </div>
            </div>
        </li>

>>>>>>> 1e1d023918bad4b24f92552656fa4bbb2e3878f3
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Planeación
    </div>
    @can('Ver-Retícula')
    <li class="nav-item">
        <a class="nav-link" href="{{url('reticulas')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Reticulas</span></a>
    </li>
    @endcan
    <li class="nav-item">
        @can('Ver-Planeacion')
        <a class="nav-link" href="{{url('vista_docentes')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Planear</span></a>
        @endcan
    </li>
    @can('Ver-Rol')
    <li class="nav-item">
        <a class="nav-link" href="{{url('roles')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Roles | Permisos</span></a>
    </li>
    @endcan

    <li class="nav-item">
        @can('Ver-Usuario')
        <a class="nav-link" href="{{url('usuarios')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Usuarios</span></a>
        @endcan
    </li>


</ul>
