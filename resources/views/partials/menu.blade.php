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

    @can('Planeacion Ver Catalogo Planeaciones')
        <li class="nav-item">
            <a class="nav-link collapsed {{ request()->is('ejes', 'plan-eventos-sesion', 'factores', 'plan-estrategia', 'reticulas', 'dias_vacaciones', 'vista_docentes') ? '' : '' }}"
               href="#" data-toggle="collapse"
               data-target="#collapseProductos"
               aria-expanded="{{ request()->is('ejes', 'plan-eventos-sesion', 'factores', 'plan-estrategia', 'reticulas', 'dias_vacaciones', 'vista_docentes') ? 'true' : 'false' }}"
               aria-controls="collapseProductos">
                <i class="fas fa-layer-group"></i>
                <span>Planeaciones</span>
            </a>

            <div id="collapseProductos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="text-align: center">
                    {{--<div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{url('plan-productos')}}">Productos Esperados</a>
                    </div>--}}


                    @can('Planeacion Ver Ejes Evaluacion')
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" style="text-align: center" href="{{url('ejes')}}">Ejes</a>
                        </div>
                    @endcan
                @can('Planeacion Ver Ejes Evaluacion')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('plan-eventos-sesion')}}">Eventos</a>
                    </div>
                 @endcan

                @can('Planeacion Ver Factores')
                    <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                        <a class="collapse-item" href="{{url('factores')}}">Factores</a>
                    </div>
                @endcan
                @can('Planeacion Ver Estrategias')
                    <div class="bg-white py-2 collapse-inner rounded" style="text-align: center">
                        <a class="collapse-item" href="{{url('plan-estrategia')}}">Estrategias</a>
                    </div>
                @endcan
                @can('Planeacion Ver Reticula')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('reticulas')}}">Reticulas</a>
                    </div>
                @endcan
                    {{--@can('Planeacion Ver Reticula')
                        <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('reticulas')}}">Aprobar Planeaciones</a>
                    </div>
                    @endcan--}}

                @can('Planeacion Ver Fechas')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('dias_vacaciones')}}">Fechas</a>
                    </div>
                @endcan
                @can('Planeacion Ver Planeacion')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" style="text-align: center" href="{{url('vista_docentes')}}">Planear</a>
                    </div>
                @endcan

                @can('Planeacion Ver ReticulasAdmin')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" style="text-align: center" href="{{ route('reticulas.indexAdmin') }}">Revisión Temarios</a>
                </div>
                @endcan
                @can('Planeacion Ver PlaneacionesAdmin')
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item text-center" href="{{ route('carreras.materias', ['id_periodo' => session('id_periodo', 0)]) }}">Revisión de planeaciones</a>
                </div>
                @endcan


                @if(session('id_carrera'))
                @can('Planeacion Ver reticulasjefe')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item text-center" href="{{ route('reticulas.materiasxreticula', ['id_carrera' => session('id_carrera')]) }}">
                            Ver Planeaciones
                        </a>
                    </div>
                @endcan
                    @endif


            </div>
        </li>
    @endcan

    @can('Investigacion Ver Catalogo Investigaciones')
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseInvestigacion"
               aria-expanded="true" aria-controls="collapseInvestigacion">
                <i class="fas fa-layer-group"></i>
                <span>Proyectos de Investigación</span>
            </a>

            <div id="collapseInvestigacion" class="collapse" aria-labelledby="headingTwo"
                 data-parent="#accordionSidebar" style="text-align: center">
                @can('Investigacion Ver Protocolo')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-g-protocolo.index')}}">Protocolos</a>
                    </div>
                @endcan

                @can('Investigacion Ver Asignacion Protocolo')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-asignacionprot.index')}}">Asignación de
                            <br>Protocolos</a>
                    </div>
                @endcan

                @can('Investigacion Ver Evaluacion Protocolo')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-r-evaluacionprot.evaluacionProtocolo')}}">Evaluación
                            de <br>Protocolos</a>
                    </div>
                @endcan

                @can('Investigacion Ver Asignacion Informe')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('investigacion.asignacion-evaluaciones.index') }}">Informes</a>
                    </div>
                @endcan

                @can('Investigacion Ver Seguimiento Informe')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('investigacion.asignacion-evaluaciones.evaluacion') }}">Evaluación
                            de <br>Informes</a>
                    </div>
                @endcan

                @can('Investigacion Ver Resultado Evaluacion Informe')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item"
                           href="{{ route('investigacion-resultados-informe.index') }}">Informes<br>Realizados</a>
                    </div>
                @endcan

                @can('Investigacion Ver Resumen')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('resumen-protocolos.index')}}">Resumen de
                            protocolos</a>
                    </div>
                @endcan

                @can('Investigacion Ver Linea')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-linea.index')}}">Líneas de <br>Investigación</a>
                    </div>
                @endcan

                @can('Investigacion Ver Convocatoria')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-g-convocatoria.index')}}">Cargar
                            Convocatoria</a>
                    </div>
                @endcan

                @can('Investigacion Ver Comite')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-comite.index')}}">Comité de <br>Investigación</a>
                    </div>
                @endcan

                @can('Investigacion Ver Proyecto Convenio')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-convenios.index')}}">Convenios/Vinculación</a>
                    </div>
                @endcan



                @can('Investigacion Ver Resultado')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-resultado.index')}}">Registro de
                            <br>Dictamen</a>
                    </div>
                @endcan

                @can('Investigacion Ver Periodo Envio Informe')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('periodos-informes.index') }}">Fechas <br>de
                            informes</a>
                    </div>
                @endcan

                @can('Investigacion Ver Preguntas Informe')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('preguntas-informe.index')}}">Preguntas Informe</a>
                    </div>
                @endcan

                @can('Investigacion Ver Valor')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-valor.index')}}">Registro de <br>Métricas</a>
                    </div>
                @endcan

                @can('Investigacion Ver Productos Esperados')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-productose.index')}}">Registro de
                            <br>Metas</a>
                    </div>
                @endcan

                @can('Investigacion Ver Aspecto')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-aspecto.index')}}">Aspectos de <br>Evaluación</a>
                    </div>
                @endcan

                @can('Investigacion Ver Horas Propuestas')
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{route('investigacion-jd-horasPro.index')}}">Propuesta de
                            <br>Horas</a>
                    </div>
                @endcan

            </div>
        </li>
    @endcan

    @can('Planeacion Ver Rol')
        <li class="nav-item">
            <a class="nav-link" href="{{url('roles')}}">
                <i class="fas fa-fw fa-table"></i>
                <span>Roles | Permisos</span></a>
        </li>
    @endcan

    @can('Planeacion Ver Usuario')
        <li class="nav-item">
            <a class="nav-link" href="{{url('usuarios')}}">
                <i class="fas fa-fw fa-table"></i>
                <span>Usuarios</span></a>
        </li>
    @endcan

    @can('Planeacion Ver Cambio Periodo')
    <li class="nav-item">
        <button type="button" class="btn btn-link nav-link text-white" data-toggle="modal" data-target="#selectPeriodModal">
            <i class="fas fa-fw fa-table"></i>
            <span>Seleccionar Período</span>
        </button>
    </li>
    @endcan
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

