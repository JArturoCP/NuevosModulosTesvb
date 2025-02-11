@extends('layouts.template')

@section('template_title')
    Asignación de Informes
@endsection
@if (Session::has('toast_success'))
    <script>
        toastr.success("{{ Session::get('toast_success') }}");
    </script>
@endif
@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <meta charset="utf-8">
    <style>
        .card-header {
            background-color: #084489;
            color: #fff;
        }

        .modal-content {
            border: 2px solid #084489;
        }

        .modal-header {
            background-color: #084489;
            color: #fff;
            border-bottom: 2px solid #084489;
        }

        .modal-title {
            font-weight: bold;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            border-top: 2px solid #084489;
        }


        .informacion p {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .informacion strong {
            font-weight: bold;
            color: #084489;
        }

        h6 {
            color: white;
        }
    </style>
@endsection

@section('content')
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link {{$active==0?'active':""}}" data-toggle="pill" href="#tabInformes">Informes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesAsignados">Informes Asignados</a>
        </li>
        {{--<li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesEvaluar">Informes a Evaluar</a>
        </li>--}}
        <li class="nav-item">
            <a class="nav-link {{$active==1?'active':""}}" data-toggle="pill" href="#tabInformesCumplidos">Informes Cumplidos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesNoCumplidos">Informes No Cumplidos</a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{$active==2?'active':""}}" data-toggle="pill" href="#tabInformesNoEnviados">Protocolos con Informes No Enviados</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesFinales">Informes Finalizados</a>
        </li>
    </ul>

    <div class="tab-content">
        <div id="tabInformes" class="tab-pane fade {{$active==0?'show active':""}}">
            <div style="height: 30px;"></div>
            <div class="row pb-3 justify-content-center">
                <div class="col-md-6">
                    <form action="{{ route('investigacion.asignacion-evaluaciones.index') }}" method="get" id="searchForm">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Buscar informe (Título, Nombre del Investigador, Tipo de Informe)" name="search" id="searchInput" value="{{ request('search') }}">
                            <button class="btn btn-outline-info" type="submit">Buscar</button>
                            <button class="btn btn-outline-info" type="button" onclick="clearSearch()">Restablecer</button>
                        </div>
                    </form>

                    <script>
                        function clearSearch() {
                            document.getElementById('searchInput').value = '';
                            document.getElementById('searchForm').submit();
                        }
                    </script>
                </div>
            </div>
            @if (count($informesSinAsignar) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes sin asignar
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Título</th>
                            <th>Investigador del Protocolo</th>
                            <th>Tipo de Informe</th>
                            <th>Detalles</th>
                            <th>Asigna un Investigador del Comité</th>
                            <th>Regresar Informe</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesSinAsignar as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles{{ $loop->index }}" title="Ver detalles">
                                        <h6>Ver detalles</h6>
                                    </button>
                                </td>
                                <td>
                                    <form action="{{ route('investigacion.asignacion-evaluaciones.store') }}" method="post" id="asignarForm{{ $loop->index }}">
                                    @csrf
                                        <input type="hidden" name="id_resultado" value="3">
                                        <input type="hidden" name="id_informe" value="{{ $informe->id_informe }}">
                                        <div class="form-group">
                                            <select class="form-control @error('id_comite') is-invalid @enderror" id="id_comite" name="id_comite">
                                                <option selected disabled>Seleccione un Investigador</option>
                                                @foreach($comites as $comite)
                                                    <option value="{{ $comite->id_comite }}" {{ old('id_comite') == $comite->id_comite ? 'selected' : '' }}>
                                                        {{ $comite->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-primary" id="btnAsignar{{ $loop->index }}">Asignar</button>
                                    </form>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            document.getElementById('btnAsignar{{ $loop->index }}').addEventListener('click', function () {
                                                Swal.fire({
                                                    title: '¿Estás seguro?',
                                                    text: '¿Deseas asignar este informe al miembro del comité seleccionado?',
                                                    icon: 'question',
                                                    showCancelButton: true,
                                                    confirmButtonText: 'Sí, asignar',
                                                    cancelButtonText: 'Cancelar',
                                                    reverseButtons: true
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        // Si el usuario confirma, envía el formulario correspondiente
                                                        document.getElementById('asignarForm{{ $loop->index }}').submit();
                                                    }
                                                });
                                            });
                                        });
                                    </script>
                                </td>
                                <td>
                                    <!-- Formulario y botón para eliminar -->
                                    <form id="eliminarInformeForm{{ $informe->id_informe }}" action="{{ route('investigacion.asignacion-evaluaciones.destroy', $informe->id_informe) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger" onclick="confirmarEliminarInforme({{ $informe->id_informe }})">
                                            Regresar Informe
                                        </button>
                                        <input type="hidden" name="informe_id" value="{{ $informe->id_informe }}">
                                    </form>
                                    <script>
                                        function confirmarEliminarInforme(informeId) {
                                            Swal.fire({
                                                title: '¿Estás seguro?',
                                                text: '¿Deseas regresar este informe?',
                                                icon: 'question',
                                                showCancelButton: true,
                                                confirmButtonText: 'Sí, regresar',
                                                cancelButtonText: 'Cancelar',
                                                reverseButtons: true
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    document.getElementById('eliminarInformeForm' + informeId).submit();
                                                }
                                            });
                                        }
                                    </script>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div id="tabInformesAsignados" class="tab-pane container fade">
            @if (count($informesAsignados) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes asignados
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Título</th>
                            <th>Investigador del Protocolo</th>
                            <th>Tipo de Informe</th>
                            <th>Período de Inicio</th>
                            <th>Periodo Fin</th>
                            <th>Investigador del Comité</th>
                            <th>Detalles</th>
                            <th>Quitar Asignación</th>
                            {{--<th></th>--}}
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesAsignados as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>
                                    @if ($informe->asignacionInforme)
                                        {{ $informe->asignacionInforme->comite->investigador->user->gnralPersonal->nombre }}
                                    @else
                                        Sin datos registrados
                                    @endif
                                </td>

                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalle{{ $loop->index }}" title="Ver detalles"><h6>Ver detalles</h6></button>
                                </td>
                                <td>
                                    <form id="eliminarAsignacionForm{{ $informe->id_asigna_informes }}" action="{{ route('investigacion.asignacion-evaluaciones.destroy', $informe->id_asigna_informes) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger" onclick="confirmarEliminarAsignacion({{ $informe->id_asigna_informes }})">
                                            Quitar Asignación
                                        </button>
                                        <input type="hidden" name="asignacion_id" value="{{ $informe->id_asigna_informes }}">
                                    </form>
                                </td>

                                <script>
                                    function confirmarEliminarAsignacion(asignacionId) {
                                        Swal.fire({
                                            title: '¿Estás seguro?',
                                            text: '¿Deseas quitar esta asignación?',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonText: 'Sí, quitar',
                                            cancelButtonText: 'Cancelar',
                                            reverseButtons: true
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                document.getElementById('eliminarAsignacionForm' + asignacionId).submit();
                                            }
                                        });
                                    }
                                </script>
                                {{--<td>
                                    <a class="btn btn-sm btn-success rounded-0" title="Seguimientos" href="{{ url("seguimiento-protocolo", $informe->id_asigna_informes) }}">
                                        Evaluar Informe
                                    </a>
                                </td>--}}
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div id="tabInformesCumplidos" class="tab-pane container fade {{$active==1?'show active':""}}">
            <form method="GET" action="" enctype="multipart/form-data" id="buscar_convocatoria">
                <div class="row mt-5 mb-1 justify-content-start">
                    <div class="col-6">
                        <select class="form-control" name="convocatoriasCumplidos" aria-labelledby="dropdownMenuButton">
                            <option value="todos_periodos" selected>Seleccionar todos los periodos</option>
                            @foreach($convocatorias as $convocatoria)
                                <option class="dropdown-item" value="{{$convocatoria->id_periodo_envio_inf}}">{{$convocatoria->fecha_inicio->format('d/m/Y')}} - {{$convocatoria->fecha_fin->format('d/m/Y')}} {{$convocatoria->observacion}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
            @if (count($informesCumplidos) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes cumplidos en este periodo
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Título</th>
                            <th>Investigador del Protocolo</th>
                            <th>Tipo de Informe</th>
                            <th>Período de Inicio</th>
                            <th>Periodo Fin</th>
                            <th>Investigador del comité</th>
                            <th>Comentario</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesCumplidos as $informee)
                            <tr>
                                <td>{{ $informee->protocolo->titulo }}</td>
                                <td>{{ $informee->protocolo->investigadorResponsable->user->gnralPersonal->nombre }}</td>
                                <td>{{ $informee->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informee->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informee->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>
                                    @if ($informee->asignacionInforme)
                                        {{ $informee->asignacionInforme->comite->investigador->user->gnralPersonal->nombre?? '' }}
                                    @else
                                        Sin datos registrados
                                    @endif
                                </td>
                                <td>
                                    @if (isset($comentarios[$informee->id_asigna_informes]) && !$comentarios[$informee->id_asigna_informes]->isEmpty())
                                            @foreach($comentarios[$informee->id_asigna_informes] as $comentario)
                                                {{ $comentario->comentario }}
                                            @endforeach
                                    @else
                                        Sin comentarios
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div id="tabInformesNoCumplidos" class="tab-pane container fade">
            @if (count($informesNoCumplidos) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes no cumplidos
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Título</th>
                            <th>Investigador del Protocolo</th>
                            <th>Tipo de Informe</th>
                            <th>Período de Inicio</th>
                            <th>Periodo Fin</th>
                            <th>Investigador del comité</th>
                            <th>Comentario</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesNoCumplidos as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>
                                    @if ($informe->asignacionInforme)
                                        {{ $informe->asignacionInforme->comite->investigador->user->gnralPersonal->nombre }}
                                    @else
                                        Sin datos registrados
                                    @endif
                                </td>
                                <td>
                                    @if (isset($comentarios[$informe->id_asigna_informes]) && !$comentarios[$informe->id_asigna_informes]->isEmpty())
                                            @foreach($comentarios[$informe->id_asigna_informes] as $comentario)
                                                {{ $comentario->comentario }}
                                            @endforeach
                                    @else
                                        Sin comentarios
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div id="tabInformesNoEnviados" class="tab-pane container fade {{$active==2?'show active':""}}">
            <form method="GET" action="" enctype="multipart/form-data" id="buscar_convocatoria1">
                <div class="row mt-5 mb-1 justify-content-start">
                    <div class="col-6">
                        <select class="form-control" name="convocatoriasNoEnviadas" aria-labelledby="dropdownMenuButton">
                            <option value="todos_periodos" selected>Seleccionar todos los periodos</option>
                            @foreach($convocatorias as $convocatoria)
                                <option class="dropdown-item" value="{{$convocatoria->id_periodo_envio_inf}}">{{$convocatoria->fecha_inicio->format('d/m/Y')}} - {{$convocatoria->fecha_fin->format('d/m/Y')}} {{$convocatoria->observacion}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <button type="submit" class="btn btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>

            @if (count($informesNoEnviadosNueva) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay protocolos con informes sin enviar en este periodo.
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <table class="table table-bordered w-100">
                        <thead>
                        <tr>
                            <th class="text-center align-middle">Titulo</th>
                            <th class="text-center align-middle">Clave registo</th>
                            <th class="text-center align-middle">Linea</th>
                            <th class="text-center align-middle">Fecha inicio</th>
                            <th class="text-center align-middle">Fecha término</th>
                            <th class="text-center align-middle">Resumen</th>
                            <th class="text-center align-middle" style="max-width: 10%; min-width: 10%;">Tarjeta técnica</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($informesNoEnviadosNueva as $protocolo)
                            <tr>
                                <td>{{$protocolo->titulo}}</td>
                                <td>{{$protocolo->clave_registro}}</td>
                                <td>{{$protocolo->linea->descripcion_l}}</td>
                                <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                                <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenAce{{ $loop->index }}" title="Ver resumen">Ver resumen</button>
                                </td>
                                <td>
                                    @php $statusEdit=$protocolo->estado==1?true:false @endphp

                                    <div class="justify-content-start row">
                                        <!--Botones-->
                                        <a href="#" data-toggle="modal"
                                           data-target="#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}"
                                           title="Tarjeta Técnica"
                                           class="btn btn-light position-relative mx-1">
                                            <i class="fas fa-tasks"></i>
                                        </a>
                                        @include("investigacion.protocolos.tarjeta-tecnica")
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @foreach($informesNoEnviadosNueva as $index => $protocolo )
                    <div class="modal fade" id="modalresumenAce{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenAceTitle{{$index}}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalresumenAce{{ $index }}">Resumen</h5>
                                    <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                                </div>
                                <div class="modal-body">
                                    <div class="container">
                                        <p class="text-justify">{{$protocolo->resumen}}</p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>


        <div id="tabInformesFinales" class="tab-pane container fade">
            @if (count($informesFinales) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes finales
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <div class="col-md-8">
                        <div class="d-flex justify-content-start mb-4">
                            <div class="form-group d-flex">
                                <select class="form-control" id="filterYear">
                                    <option value="all">Seleccionar todos los años</option>
                                    @foreach($anios as $anio)
                                        <option value="{{ $anio }}">{{ $anio }}</option>
                                    @endforeach
                                </select>
                                <button id="applyFilter" class="btn btn-secondary ml-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="informesTable">
                                <thead>
                                <tr>
                                    <th>Título del Protocolo</th>
                                    <th>Investigador</th>
                                    <th>Fecha de Inicio</th>
                                    <th>Fecha de Fin</th>
                                    <th>Fecha de Elaboración</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($informesFinales as $informe)
                                    <tr data-year="{{ date('Y', strtotime($informe->fecha_elaboracion)) }}">
                                        <td>{{ $informe->titulo }}</td>
                                        <td>{{ $informe->investigador }}</td>
                                        <td>{{ $informe->f_inicio }}</td>
                                        <td>{{ $informe->f_fin }}</td>
                                        <td>{{ date('Y-m-d', strtotime($informe->fecha_elaboracion)) }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <script>
            document.getElementById('applyFilter').addEventListener('click', function() {
                var year = document.getElementById('filterYear').value;
                var rows = document.querySelectorAll('#informesTable tbody tr');

                rows.forEach(function(row) {
                    if (year === 'all' || row.getAttribute('data-year') === year) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        </script>



    @foreach($informesAsignados as $index => $informe)
            <div class="modal fade" id="modalDetalle{{ $index }}" tabindex="-1" role="dialog" aria-labelledby="modalDetalleTitle{{ $index }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $informe->protocolo->titulo }}</h5>
                            <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Información General:</h6>
                                        <p><strong>Clave de Registro:</strong> {{ $informe->protocolo->clave_registro }}</p>
                                        <p><strong>Convocatoria:</strong> {{$informe->protocolo->convocatoria->fecha_inicio }} a {{$informe->protocolo->convocatoria->fecha_fin}}</p>
                                        <p><strong>Nombre de la Convocatoria:</strong> {{$informe->protocolo->convocatoria->observaciones }}</p>
                                        <p><strong>Línea:</strong> {{$informe->protocolo->linea->descripcion_l  }}</p>
                                        {{--<p><strong>Carrera del Investigador:</strong> {{ $informe->protocolo->investigadorResponsable->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre }} </p>--}}
                                        <p><strong>Investigador Encargado del Protocolo:</strong> {{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }} </p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Otros Detalles:</h6>
                                        <p><strong>Estudiante(s) Colaborador(es):</strong>
                                        @if(isset($estudiantesColaboradoresAsignados[$informe->id_informe]) && !empty($estudiantesColaboradoresAsignados[$informe->id_informe]))
                                            @foreach($estudiantesColaboradoresAsignados[$informe->id_informe] as $estudiante)
                                                <p>{{ $estudiante->nombre ?? '' }} {{ $estudiante->apaterno ?? '' }} {{ $estudiante->amaterno ?? '' }}</p>
                                            @endforeach
                                        @else
                                            <p>Sin investigador estudiante</p>
                                            @endif
                                            </p>
                                            <p><strong>Tipo de Informe:</strong> {{ $informe->tipoInforme->descripcion }}</p>
                                            <p><strong>Período de Inicio:</strong> {{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Período de Fin:</strong> {{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Investigador Encargado del Comité:</strong>  @if ($informe->asignacionInforme)
                                                    {{ $informe->asignacionInforme->comite->investigador->user->gnralPersonal->nombre }}
                                                @else
                                                    Sin datos registrados
                                                @endif</p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                            <p><strong>Producto(s) Esperado(s):</strong></p>
                            <ul>
                                @if (!empty($informe->productos_esperados))
                                    @foreach ($informe->productos_esperados as $producto)
                                        <li>{{ $producto }}</li>
                                    @endforeach
                                @else
                                    <li>No hay productos esperados</li>
                                @endif
                            </ul>
                                </div>
                                <div class="col-md-4">
                            <p><strong>Documento(s):</strong></p>
                            <ul>
                                @if (!empty($urls_protprod[$informe->id_informe]))
                                    @foreach($urls_protprod[$informe->id_informe] as $url)
                                        <li><a href="{{ $url }}" target="_blank">Documento</a></li>
                                    @endforeach
                                @else
                                    <li>No hay documentos disponibles</li>
                                @endif
                            </ul>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <p><strong>Actividades:</strong></p>
                                    @if(($actividadesPorInforme[$informe->id_informe]))
                                        <ul>
                                            @foreach($actividadesPorInforme[$informe->id_informe] as $actividad)
                                                <li>{{ $actividad->descripcion }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>Sin actividades asignadas para este informe.</p>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Evidencias:</strong></p>
                                    @if(($evidenciasPorInforme[$informe->id_informe]))
                                        <ul>
                                            @foreach($evidenciasPorInforme[$informe->id_informe] as $evidencia)
                                                <li>{{ $evidencia->etiqueta }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>Sin evidencias asignadas para este informe.</p>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                <p><strong>Documentos de las Evidencias:</strong></p>
                                <ul>
                                    @foreach($urls[$informe->id_informe] ?? [] as $url)
                                        <li><a href="{{ $url }}" target="_blank">Documento</a></li>
                                    @endforeach
                                </ul>
                                </div>
                            </div>
                            {{--<p><strong>Observación de las Actividades:</strong></p>
                                <?php
                                $justificacionesSeguimientosAct = DB::table('inv_seguimiento_act')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            <ul>
                            @foreach($justificacionesSeguimientosAct as $justificacion)
                                <li>{{ $justificacion->justificacion }}</li>
                            @endforeach
                            </ul>
                            <p><strong>Observación Producto(s) Esperado(s):</strong></p>
                                <?php
                                $justificacionesSeguimientosMetas = DB::table('inv_seguimiento_metas')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            <ul>
                            @foreach($justificacionesSeguimientosMetas as $justificacion)
                                <li>{{ $justificacion->justificacion }}</li>
                            @endforeach
                            </ul>--}}
                            {{--<p><strong>Resumen:</strong> {{$informe->protocolo->resumen}}</p>--}}
                            <p><strong>Observaciones:</strong> {{ $informe->observaciones }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    @foreach($informesSinAsignar as $index => $informe)
            <div class="modal fade" id="modalDetalles{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalDetallesTitle{{$index}}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalDetalleTitle{{ $index }}">{{ $informe->protocolo->titulo }}</h5>
                            <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                        </div>
                        <div class="modal-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Clave de Registro:</strong> {{ $informe->protocolo->clave_registro }}</p>
                                        <p><strong>Investigador Encargado del Protocolo:</strong> {{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }}</p>
                                        <p><strong>Convocatoria del protocolo:</strong> {{$informe->protocolo->convocatoria->fecha_inicio }} a {{$informe->protocolo->convocatoria->fecha_fin}}</p>
                                        <p><strong>Nombre de la Convocatoria:</strong> {{$informe->protocolo->convocatoria->observaciones }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Línea:</strong> {{$informe->protocolo->linea->descripcion_l }}</p>
                                        {{--<p><strong>Carrera del Investigador:</strong> {{ $informe->protocolo->investigadorResponsable->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre }} </p>--}}
                                        <p><strong>Tipo de Informe:</strong> {{ $informe->tipoInforme->descripcion }}</p>
                                        <p><strong>Estudiante(s) Colaborador(es):</strong>
                                        @if(isset($estudiantesColaboradores[$informe->id_informe]) && !empty($estudiantesColaboradores[$informe->id_informe]))
                                            @foreach($estudiantesColaboradores[$informe->id_informe] as $estudiante)
                                                <p>{{ $estudiante->nombre ?? '' }} {{ $estudiante->apaterno ?? '' }} {{ $estudiante->amaterno ?? '' }}</p>
                                            @endforeach
                                        @else
                                            <p>Sin investigador estudiante</p>
                                            @endif
                                            </p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row ml-1">
                                    <p><strong>Fecha de elaboración de informe:  </strong>  {{\Carbon\Carbon::parse($informe->fecha_elaboracion)->format('Y-m-d')}}</p>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                            <p><strong>Producto(s) Esperado(s):</strong></p>
                            <ul>
                                @if (!empty($informe->productos_esperados))
                                    @foreach ($informe->productos_esperados as $producto)
                                        <li>{{ $producto }}</li>
                                    @endforeach
                                @else
                                    <li>No hay productos esperados</li>
                                @endif
                            </ul>
                                </div>
                                <div class="col-md-4">
                            <p><strong>Documento(s):</strong></p>
                            <ul>
                                @if (!empty($urls_protprod[$informe->id_informe]))
                                    @foreach($urls_protprod[$informe->id_informe] as $url)
                                        <li><a href="{{ $url }}" target="_blank">Documento</a></li>
                                    @endforeach
                                @else
                                    <li>No hay documentos disponibles</li>
                                @endif
                            </ul>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <p><strong>Actividades:</strong></p>
                                    @if(($actividadesPorInforme[$informe->id_informe]))
                                        <ul>
                                            @foreach($actividadesPorInforme[$informe->id_informe] as $actividad)
                                                <li>{{ $actividad->descripcion }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>Sin actividades asignadas para este informe.</p>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Evidencias:</strong></p>
                                    @if(($evidenciasPorInforme[$informe->id_informe]))
                                        <ul>
                                            @foreach($evidenciasPorInforme[$informe->id_informe] as $evidencia)
                                                <li>{{ $evidencia->etiqueta }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>Sin evidencias asignadas para este informe.</p>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Documentos de las Evidencias:</strong></p>
                                    <ul>
                                        @foreach($urls[$informe->id_informe] ?? [] as $url)
                                            <li><a href="{{ $url }}" target="_blank">Documento</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            {{--<p><strong>Observación de las Actividades:</strong></p>
                                <?php
                                $justificacionesSeguimientosAct = DB::table('inv_seguimiento_act')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            <ul>
                            @foreach($justificacionesSeguimientosAct as $justificacion)
                                <li>{{ $justificacion->justificacion }}</li>
                            @endforeach
                            </ul>--}}
                            {{--<p><strong>Observación Producto(s) Esperado(s):</strong></p>
                                <?php
                                $justificacionesSeguimientosMetas = DB::table('inv_seguimiento_metas')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            <ul>
                            @foreach($justificacionesSeguimientosMetas as $justificacion)
                                <li>{{ $justificacion->justificacion }}</li>
                            @endforeach
                            </ul>--}}
                            {{--<p><strong>Resumen:</strong> {{$informe->protocolo->resumen}}</p>--}}
                            <p><strong>Observaciones:</strong> {{ $informe->observaciones }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
