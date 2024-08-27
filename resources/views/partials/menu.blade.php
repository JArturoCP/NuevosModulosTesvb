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
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Catalogos
    </div>
    @can('Ver-Planeacion-Catalogo_Planeaciones')
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProductos"
               aria-expanded="true" aria-controls="collapseProductos">
                <i class="fas fa-layer-group"></i>
                <span>Planeaciones</span>
            </a>


            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
                @can('Ver-Planeacion-Plan_Producto')
                    <div class="bg-white py-2 collapse-inner rounded">

                        <a class="collapse-item" href="{{url('plan-productos')}}">Productos Esperados</a>
                    </div>
                @endcan

                @can('Ver-Planeacion-Ejes-Evaluacion')
                    <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                        <a class="collapse-item" href="{{url('factores')}}">Factores</a>
                    </div>
                @endcan
                @can('Ver-Planeacion-Estrategias')
                    <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                        <a class="collapse-item" href="{{url('plan-estrategia')}}">Estrategias</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Ejes-Evaluacion')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('ejes')}}">Ejes</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Fechas')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('dias_vacaciones')}}">Fechas</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Retícula')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('reticulas')}}">Reticulas</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Planeacion')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('vista_docentes')}}">Planear</a>
                    </div>
                @endcan
            </div>

        </li>
    @endcan


    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseInvestigacion"
           aria-expanded="true" aria-controls="collapseInvestigacion">
            <i class="fas fa-layer-group"></i>
            <span>Proyectos de Investigación</span>
        </a>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Protocolo')
                <div class="bg-white py-2 collapse-inner rounded">
                    {{-- <h6 class="collapse-header">Custom Components:</h6>--}}
                    <a class="collapse-item" href="{{route('investigacion-g-protocolo.index')}}">Protocolos</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Asignacion')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item"  href="{{route('investigacion-jd-asignacionprot.index')}}">Asignación de <br>Protocolos</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Horas_Propuestas')
                <div class="bg-white py-2 collapse-inner rounded">
                    {{-- <h6 class="collapse-header">Custom Components:</h6>--}}
                    <a class="collapse-item" href="{{route('investigacion-jd-horasPro.index')}}">Propuesta de <br>Horas</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Evaluacion')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-r-evaluacionprot.evaluacionProtocolo')}}">Evaluación de <br>Protocolos</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Asignacion-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('investigacion.asignacion-evaluaciones.index') }}">Informes</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Seguimiento-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('investigacion.asignacion-evaluaciones.evaluacion') }}">Evaluación de <br>Informes</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Resultado-Evaluacion-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('investigacion-resultados-informe.index') }}">Informes<br>Realizados</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Periodo-Envio-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('periodos-informes.index') }}">Fechas <br>de informes</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Preguntas-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('preguntas-informe.index')}}">Preguntas Informe</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Productose')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-productose.index')}}">Registro de <br>Metas</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Aspecto')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-aspecto.index')}}">Aspectos de <br>Evaluación</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Valor')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-valor.index')}}">Registro de <br>Métricas</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Resultado')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-resultado.index')}}">Registro de <br>Dictamen</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Linea')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-linea.index')}}">Líneas de <br>Investigación</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Convocatoria')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-g-convocatoria.index')}}">Cargar Convocatoria</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Comite')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-comite.index')}}">Comité de <br>Investigación</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-ProyectoConvenio')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-convenios.index')}}">Convenios/Vinculación</a>
                </div>
            @endcan
        </div>


        {{--<div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            <div class="bg-white py-2 collapse-inner rounded"> //PERMISOS PARA REVISAR PORQUE SON
                <a class="collapse-item" href="{{route('investigacion-jd-informe.index')}}">Informes Trimestrales</a>
            </div>
        </div>--}}

        {{--<div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{route('investigacion-jd-rol.index')}}">Roles</a>
            </div>
        </div>--}}
        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-ProyectoConvenio')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('resumen-protocolos.index')}}">Resumen de protocolos</a>
                </div>
            @endcan
        </div>

    </li>



    {{--<li class="nav-item">
         <a class="nav-link" href="{{url('dias_vacaciones')}}">
             <i class="fas fa-fw fa-table"></i>
             <span>Fechas</span></a>
     </li>--}}

    {{---<hr class="sidebar-divider">
    <div class="sidebar-heading">
        Planeación
    </div>

    <li class="nav-item">
        <a class="nav-link" href="{{url('reticulas')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Reticulas</span></a>
    </li>--}}
    {{--<li class="nav-item">
        <a class="nav-link" href="{{url('vista_docentes')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Planear</span></a>
    </li>--}}


    @can('Ver-Planeacion-Rol')
        <li class="nav-item">
            <a class="nav-link" href="{{url('roles')}}">
                <i class="fas fa-fw fa-table"></i>
                <span>Roles | Permisos</span></a>
        </li>
    @endcan


    <li class="nav-item">
        @can('Ver-Planeacion-Usuario')
            <a class="nav-link" href="{{url('usuarios')}}">
                <i class="fas fa-fw fa-table"></i>
                <span>Usuarios</span></a>
        @endcan
    </li>
    <li class="nav-item">
        <button type="button" class="btn btn-link nav-link text-white" data-toggle="modal" data-target="#selectPeriodModal">
            <i class="fas fa-fw fa-table"></i>
            <span>Seleccionar Período</span>
        </button>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </li>

    @include('partials.modal_periodo')

</ul>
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
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Catalogos
    </div>
    @can('Ver-Planeacion-Catalogo_Planeaciones')
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProductos"
               aria-expanded="true" aria-controls="collapseProductos">
                <i class="fas fa-layer-group"></i>
                <span>Planeaciones</span>
            </a>


            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
                @can('Ver-Planeacion-Plan_Producto')
                    <div class="bg-white py-2 collapse-inner rounded">

                        <a class="collapse-item" href="{{url('plan-productos')}}">Productos Esperados</a>
                    </div>
                @endcan

                @can('Ver-Planeacion-Ejes-Evaluacion')
                    <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                        <a class="collapse-item" href="{{url('factores')}}">Factores</a>
                    </div>
                @endcan
                @can('Ver-Planeacion-Estrategias')
                    <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                        <a class="collapse-item" href="{{url('plan-estrategia')}}">Estrategias</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Ejes-Evaluacion')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('ejes')}}">Ejes</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Fechas')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('dias_vacaciones')}}">Fechas</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Retícula')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('reticulas')}}">Reticulas</a>
                    </div>
                @endcan
            </div>
            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                @can('Ver-Planeacion-Planeacion')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('vista_docentes')}}">Planear</a>
                    </div>
                @endcan
            </div>

        </li>
    @endcan


    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseInvestigacion"
           aria-expanded="true" aria-controls="collapseInvestigacion">
            <i class="fas fa-layer-group"></i>
            <span>Proyectos de Investigación</span>
        </a>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Protocolo')
                <div class="bg-white py-2 collapse-inner rounded">
                    {{-- <h6 class="collapse-header">Custom Components:</h6>--}}
                    <a class="collapse-item" href="{{route('investigacion-g-protocolo.index')}}">Protocolos</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Asignacion')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item"  href="{{route('investigacion-jd-asignacionprot.index')}}">Asignación de <br>Protocolos</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Horas_Propuestas')
                <div class="bg-white py-2 collapse-inner rounded">
                    {{-- <h6 class="collapse-header">Custom Components:</h6>--}}
                    <a class="collapse-item" href="{{route('investigacion-jd-horasPro.index')}}">Propuesta de <br>Horas</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Evaluacion')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-r-evaluacionprot.evaluacionProtocolo')}}">Evaluación de <br>Protocolos</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Asignacion-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('investigacion.asignacion-evaluaciones.index') }}">Informes</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Seguimiento-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('investigacion.asignacion-evaluaciones.evaluacion') }}">Evaluación de <br>Informes</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Resultado-Evaluacion-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('investigacion-resultados-informe.index') }}">Informes<br>Realizados</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Periodo-Envio-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('periodos-informes.index') }}">Fechas <br>de informes</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Preguntas-Informe')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('preguntas-informe.index')}}">Preguntas Informe</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Productose')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-productose.index')}}">Registro de <br>Metas</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Aspecto')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-aspecto.index')}}">Aspectos de <br>Evaluación</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Valor')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-valor.index')}}">Registro de <br>Métricas</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Resultado')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-resultado.index')}}">Registro de <br>Dictamen</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Linea')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-linea.index')}}">Líneas de <br>Investigación</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Convocatoria')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-g-convocatoria.index')}}">Cargar Convocatoria</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-Comite')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-comite.index')}}">Comité de <br>Investigación</a>
                </div>
            @endcan
        </div>

        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-ProyectoConvenio')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('investigacion-jd-convenios.index')}}">Convenios/Vinculación</a>
                </div>
            @endcan
        </div>


        {{--<div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            <div class="bg-white py-2 collapse-inner rounded"> //PERMISOS PARA REVISAR PORQUE SON
                <a class="collapse-item" href="{{route('investigacion-jd-informe.index')}}">Informes Trimestrales</a>
            </div>
        </div>--}}

        {{--<div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{route('investigacion-jd-rol.index')}}">Roles</a>
            </div>
        </div>--}}
        <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
            @can('Ver-Investigacion-ProyectoConvenio')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{route('resumen-protocolos.index')}}">Resumen de protocolos</a>
                </div>
            @endcan
        </div>

    </li>



    {{--<li class="nav-item">
         <a class="nav-link" href="{{url('dias_vacaciones')}}">
             <i class="fas fa-fw fa-table"></i>
             <span>Fechas</span></a>
     </li>--}}

    {{---<hr class="sidebar-divider">
    <div class="sidebar-heading">
        Planeación
    </div>

    <li class="nav-item">
        <a class="nav-link" href="{{url('reticulas')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Reticulas</span></a>
    </li>--}}
    {{--<li class="nav-item">
        <a class="nav-link" href="{{url('vista_docentes')}}">
            <i class="fas fa-fw fa-table"></i>
            <span>Planear</span></a>
    </li>--}}


    @can('Ver-Planeacion-Rol')
        <li class="nav-item">
            <a class="nav-link" href="{{url('roles')}}">
                <i class="fas fa-fw fa-table"></i>
                <span>Roles | Permisos</span></a>
        </li>
    @endcan


    <li class="nav-item">
        @can('Ver-Planeacion-Usuario')
            <a class="nav-link" href="{{url('usuarios')}}">
                <i class="fas fa-fw fa-table"></i>
                <span>Usuarios</span></a>
        @endcan
    </li>
    <li class="nav-item">
        <button type="button" class="btn btn-link nav-link text-white" data-toggle="modal" data-target="#selectPeriodModal">
            <i class="fas fa-fw fa-table"></i>
            <span>Seleccionar Período</span>
        </button>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </li>

    @include('partials.modal_periodo')

</ul>
