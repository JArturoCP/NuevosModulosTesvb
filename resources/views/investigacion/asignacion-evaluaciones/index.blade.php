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
            <a class="nav-link active" data-toggle="pill" href="#tabInformes">Informes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesAsignados">Informes Asignados</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesEvaluar">Informes a Evaluar</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesCumplidos">Informes Cumplidos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesNoCumplidos">Informes No Cumplidos</a>
        </li>
    </ul>

    <div class="tab-content">
        <div id="tabInformes" class="tab-pane fade show active">
            <div class="row pb-3 justify-content-center">
                <div class="col-md-6">
                    <form action="{{ route('investigacion.asignacion-evaluaciones.index') }}" method="get" id="searchForm">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Buscar informe" name="search" id="searchInput" value="{{ request('search') }}">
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
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesSinAsignar as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->name }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles{{ $loop->index }}" title="Ver detalles">
                                        <h6>Ver detalles</h6>
                                    </button>
                                </td>
                                <td>
                                    <form action="{{ route('investigacion.asignacion-evaluaciones.store') }}" method="post" id="asignarForm">
                                        @csrf
                                        <input type="hidden" name="id_resultado" value="5">
                                        <input type="hidden" name="id_informe" value="{{ $informe->id_informe }}">
                                        <div class="form-group">
                                            <select class="form-control @error('id_comite') is-invalid @enderror" id="id_comite" name="id_comite">
                                                <option selected disabled>Seleccione un Investigador</option>
                                                @foreach($comites as $comite)
                                                    <option value="{{ $comite->id_comite }}" {{ old('id_comite') == $comite->id_comite ? 'selected' : '' }}>
                                                        {{ $comite->investigador->user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-primary" id="btnAsignar">Asignar</button>
                                    </form>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            document.getElementById('btnAsignar').addEventListener('click', function () {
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
                                                        // Si el usuario confirma, envía el formulario
                                                        document.getElementById('asignarForm').submit();
                                                    }
                                                });
                                            });
                                        });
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
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesAsignados as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->name }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>
                                    @if ($informe->asignacionInforme)
                                        {{ $informe->asignacionInforme->comite->investigador->user->name }}
                                    @else
                                        Sin datos registrados
                                    @endif
                                </td>

                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalle{{ $loop->index }}" title="Ver detalles"><h6>Ver detalles</h6></button>
                                </td>
                                <td>
                                    <a class="btn-sm btn-success" title="Seguimientos" href="{{url("seguimiento-protocolo",$informe->id_asigna_informes)}}">
                                        Evaluar Informe
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div id="tabInformesEvaluar" class="tab-pane container fade">
            @if (count($informeEvaluar) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes por evaluar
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
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informeEvaluar as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->name }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>
                                    @if ($informe->asignacionInforme)
                                        {{ $informe->asignacionInforme->comite->investigador->user->name }}
                                    @else
                                        Sin datos registrados
                                    @endif
                                </td>

                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalleEv{{ $loop->index }}" title="Ver detalles"><h6>Ver detalles</h6></button>
                                </td>
                                <td>
                                    <a class="btn-sm btn-success" title="Seguimientos" href="{{url("seguimiento-protocolo",$informe->id_asigna_informes)}}">
                                        Evaluar Informe
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            @endif
        </div>


        <div id="tabInformesCumplidos" class="tab-pane container fade">
            @if (count($informesCumplidos) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes cumplidos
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

                        @foreach($informesCumplidos as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->name }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>
                                    @if ($informe->asignacionInforme)
                                        {{ $informe->asignacionInforme->comite->investigador->user->name }}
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
                                <td>{{ $informe->protocolo->investigadorResponsable->user->name }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>
                                    @if ($informe->asignacionInforme)
                                        {{ $informe->asignacionInforme->comite->investigador->user->name }}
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
                                        <p><strong>Carrera:</strong> {{$informe->protocolo->linea->carrera->nombre }}</p>
                                        <p><strong>Investigador Encargado del Protocolo:</strong> {{ $informe->protocolo->investigadorResponsable->user->name }} </p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Otros Detalles:</h6>
                                        <p><strong>Estudiante(s) Colaborador(es):</strong>
                                        @if($informe->protocolo->investigadorestudiante->isNotEmpty())
                                                <?php
                                                $estudiantes = DB::table('inv_investigador_estudiante')
                                                    ->join('gnral_alumnos', 'inv_investigador_estudiante.id_usuario', '=', 'gnral_alumnos.id_usuario')
                                                    ->leftJoin('users', 'gnral_alumnos.id_usuario', '=', 'users.id')
                                                    ->select('gnral_alumnos.nombre', 'gnral_alumnos.apaterno', 'gnral_alumnos.amaterno', 'users.name')
                                                    ->where('inv_investigador_estudiante.id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($estudiantes as $estudiante)
                                                <p>{{ $estudiante->nombre ?? '' }} {{ $estudiante->apaterno ?? '' }} {{ $estudiante->amaterno ?? '' }} {{ $estudiante->name ?? '' }}</p>
                                            @endforeach
                                        @else
                                            Sin investigador estudiante asignado
                                            @endif
                                            </p>
                                            <p><strong>Tipo de Informe:</strong> {{ $informe->tipoInforme->descripcion }}</p>
                                            <p><strong>Período de Inicio:</strong> {{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Período de Fin:</strong> {{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Investigador Encargado del Comité:</strong>  @if ($informe->asignacionInforme)
                                                    {{ $informe->asignacionInforme->comite->investigador->user->name }}
                                                @else
                                                    Sin datos registrados
                                                @endif</p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <p><strong>Producto(s) Esperado(s):</strong></p>
                            @if($informe->protocolo->productosEsperados->isNotEmpty())
                                <ul>
                                        <?php
                                        $productosEsperados = DB::table('inv_protprod')
                                            ->join('inv_productose', 'inv_protprod.id_productoe', '=', 'inv_productose.id_productose')
                                            ->select('inv_productose.descripcion_pe')
                                            ->where('inv_protprod.id_protocolo', $informe->protocolo->id_protocolo)
                                            ->get();
                                        ?>
                                    @foreach($productosEsperados as $productoEsperado)
                                        <li>{{ $productoEsperado->descripcion_pe }}</li>
                                    @endforeach
                                </ul>
                            @else
                                Sin productos esperados asignados
                            @endif
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Actividades:</strong></p>
                                    @if($informe->protocolo->actividades->isNotEmpty())
                                        <ul>
                                                <?php
                                                $actividades = DB::table('inv_actividades')
                                                    ->select('descripcion')
                                                    ->where('id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($actividades as $actividad)
                                                <li>{{ $actividad->descripcion }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        Sin actividades asignadas
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Evidencias:</strong></p>
                                    @if($informe->protocolo->actividades->isNotEmpty())
                                        <ul>
                                                <?php
                                                $evidencias = DB::table('inv_actividades')
                                                    ->select('etiqueta')
                                                    ->where('id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($evidencias as $evidencia)
                                                <li>{{ $evidencia->etiqueta }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        Sin evidencias asignadas
                                    @endif
                                </div>
                            </div>
                            <p><strong>Observación de las Actividades:</strong></p>
                                <?php
                                $justificacionesSeguimientosAct = DB::table('inv_seguimiento_act')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            @foreach($justificacionesSeguimientosAct as $justificacion)
                                <p>{{ $justificacion->justificacion }}</p>
                            @endforeach

                            <p><strong>Observación Producto(s) Esperado(s):</strong></p>
                                <?php
                                $justificacionesSeguimientosMetas = DB::table('inv_seguimiento_metas')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            @foreach($justificacionesSeguimientosMetas as $justificacion)
                                <p>{{ $justificacion->justificacion }}</p>
                            @endforeach
                            <p><strong>Resumen:</strong> {{$informe->protocolo->resumen}}</p>
                            <p><strong>Observaciones:</strong> {{ $informe->observaciones }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @foreach($informeEvaluar as $index => $informe)
            <div class="modal fade" id="modalDetalleEv{{ $index }}" tabindex="-1" role="dialog" aria-labelledby="modalDetalleTitle{{ $index }}" aria-hidden="true">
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
                                        <p><strong>Carrera:</strong> {{$informe->protocolo->linea->carrera->nombre }}</p>
                                        <p><strong>Investigador Encargado del Protocolo:</strong> {{ $informe->protocolo->investigadorResponsable->user->name }} </p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Otros Detalles:</h6>
                                        <p><strong>Estudiante(s) Colaborador(es):</strong>
                                        @if($informe->protocolo->investigadorestudiante->isNotEmpty())
                                                <?php
                                                $estudiantes = DB::table('inv_investigador_estudiante')
                                                    ->join('gnral_alumnos', 'inv_investigador_estudiante.id_usuario', '=', 'gnral_alumnos.id_usuario')
                                                    ->leftJoin('users', 'gnral_alumnos.id_usuario', '=', 'users.id')
                                                    ->select('gnral_alumnos.nombre', 'gnral_alumnos.apaterno', 'gnral_alumnos.amaterno', 'users.name')
                                                    ->where('inv_investigador_estudiante.id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($estudiantes as $estudiante)
                                                <p>{{ $estudiante->nombre ?? '' }} {{ $estudiante->apaterno ?? '' }} {{ $estudiante->amaterno ?? '' }} {{ $estudiante->name ?? '' }}</p>
                                            @endforeach
                                        @else
                                            Sin investigador estudiante asignado
                                            @endif
                                            </p>
                                            <p><strong>Tipo de Informe:</strong> {{ $informe->tipoInforme->descripcion }}</p>
                                            <p><strong>Período de Inicio:</strong> {{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Período de Fin:</strong> {{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Investigador Encargado del Comité:</strong> @if ($informe->asignacionInforme)
                                                    {{ $informe->asignacionInforme->comite->investigador->user->name }}
                                                @else
                                                    Sin datos registrados
                                                @endif</p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <p><strong>Producto(s) Esperado(s):</strong></p>
                            @if($informe->protocolo->productosEsperados->isNotEmpty())
                                <ul>
                                        <?php
                                        $productosEsperados = DB::table('inv_protprod')
                                            ->join('inv_productose', 'inv_protprod.id_productoe', '=', 'inv_productose.id_productose')
                                            ->select('inv_productose.descripcion_pe')
                                            ->where('inv_protprod.id_protocolo', $informe->protocolo->id_protocolo)
                                            ->get();
                                        ?>
                                    @foreach($productosEsperados as $productoEsperado)
                                        <li>{{ $productoEsperado->descripcion_pe }}</li>
                                    @endforeach
                                </ul>
                            @else
                                Sin productos esperados asignados
                            @endif
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Actividades:</strong></p>
                                    @if($informe->protocolo->actividades->isNotEmpty())
                                        <ul>
                                                <?php
                                                $actividades = DB::table('inv_actividades')
                                                    ->select('descripcion')
                                                    ->where('id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($actividades as $actividad)
                                                <li>{{ $actividad->descripcion }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        Sin actividades asignadas
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Evidencias:</strong></p>
                                    @if($informe->protocolo->actividades->isNotEmpty())
                                        <ul>
                                                <?php
                                                $evidencias = DB::table('inv_actividades')
                                                    ->select('etiqueta')
                                                    ->where('id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($evidencias as $evidencia)
                                                <li>{{ $evidencia->etiqueta }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        Sin evidencias asignadas
                                    @endif
                                </div>
                            </div>
                            <p><strong>Observación de las Actividades:</strong></p>
                                <?php
                                $justificacionesSeguimientosAct = DB::table('inv_seguimiento_act')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            @foreach($justificacionesSeguimientosAct as $justificacion)
                                <p>{{ $justificacion->justificacion }}</p>
                            @endforeach

                            <p><strong>Observación Producto(s) Esperado(s):</strong></p>
                                <?php
                                $justificacionesSeguimientosMetas = DB::table('inv_seguimiento_metas')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            @foreach($justificacionesSeguimientosMetas as $justificacion)
                                <p>{{ $justificacion->justificacion }}</p>
                            @endforeach
                            <p><strong>Resumen:</strong> {{$informe->protocolo->resumen}}</p>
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
                                        <p><strong>Investigador Encargado del Protocolo:</strong> {{ $informe->protocolo->investigadorResponsable->user->name }}</p>
                                        <p><strong>Convocatoria del protocolo:</strong> {{$informe->protocolo->convocatoria->fecha_inicio }} a {{$informe->protocolo->convocatoria->fecha_fin}}</p>
                                        <p><strong>Nombre de la Convocatoria:</strong> {{$informe->protocolo->convocatoria->observaciones }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Línea:</strong> {{$informe->protocolo->linea->descripcion_l }}</p>
                                        <p><strong>Carrera:</strong> {{$informe->protocolo->linea->carrera->nombre }}</p>
                                        <p><strong>Tipo de Informe:</strong> {{ $informe->tipoInforme->descripcion }}</p>
                                        <p><strong>Estudiante(s) Colaborador(es):</strong>
                                        @if($informe->protocolo->investigadorestudiante->isNotEmpty())

                                                    <?php
                                                    $estudiantes = DB::table('inv_investigador_estudiante')
                                                        ->join('gnral_alumnos', 'inv_investigador_estudiante.id_usuario', '=', 'gnral_alumnos.id_usuario')
                                                        ->leftJoin('users', 'gnral_alumnos.id_usuario', '=', 'users.id')
                                                        ->select('gnral_alumnos.nombre', 'gnral_alumnos.apaterno', 'gnral_alumnos.amaterno', 'users.name')
                                                        ->where('inv_investigador_estudiante.id_protocolo', $informe->protocolo->id_protocolo)
                                                        ->get();
                                                    ?>
                                                @foreach($estudiantes as $estudiante)
                                                    <p>
                                                        {{ $estudiante->nombre ?? '' }} {{ $estudiante->apaterno ?? '' }} {{ $estudiante->amaterno ?? '' }} {{ $estudiante->name ?? '' }}
                                                    </p>
                                                @endforeach

                                        @else
                                            Sin investigador estudiante asignado
                                            @endif
                                            </p>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <p><strong>Producto(s) Esperado(s):</strong></p>
                            @if($informe->protocolo->productosEsperados->isNotEmpty())
                                <ul>
                                        <?php
                                        $productosEsperados = DB::table('inv_protprod')
                                            ->join('inv_productose', 'inv_protprod.id_productoe', '=', 'inv_productose.id_productose')
                                            ->select('inv_productose.descripcion_pe')
                                            ->where('inv_protprod.id_protocolo', $informe->protocolo->id_protocolo)
                                            ->get();
                                        ?>
                                    @foreach($productosEsperados as $productoEsperado)
                                        <li>{{ $productoEsperado->descripcion_pe }}</li>
                                    @endforeach
                                </ul>
                            @else
                                Sin productos esperados asignados
                            @endif
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Actividades:</strong></p>
                                    @if($informe->protocolo->actividades->isNotEmpty())
                                        <ul>
                                                <?php
                                                $actividades = DB::table('inv_actividades')
                                                    ->select('descripcion')
                                                    ->where('id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($actividades as $actividad)
                                                <li>{{ $actividad->descripcion }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        Sin actividades asignadas
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Evidencias:</strong></p>
                                    @if($informe->protocolo->actividades->isNotEmpty())
                                        <ul>
                                                <?php
                                                $evidencias = DB::table('inv_actividades')
                                                    ->select('etiqueta')
                                                    ->where('id_protocolo', $informe->protocolo->id_protocolo)
                                                    ->get();
                                                ?>
                                            @foreach($evidencias as $evidencia)
                                                <li>{{ $evidencia->etiqueta }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        Sin evidencias asignadas
                                    @endif
                                </div>
                            </div>
                            <p><strong>Observación de las Actividades:</strong></p>
                                <?php
                                $justificacionesSeguimientosAct = DB::table('inv_seguimiento_act')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            @foreach($justificacionesSeguimientosAct as $justificacion)
                                <p>{{ $justificacion->justificacion }}</p>
                            @endforeach

                            <p><strong>Observación Producto(s) Esperado(s):</strong></p>
                                <?php
                                $justificacionesSeguimientosMetas = DB::table('inv_seguimiento_metas')
                                    ->select('justificacion')
                                    ->where('id_informe', $informe->id_informe)
                                    ->get();
                                ?>
                            @foreach($justificacionesSeguimientosMetas as $justificacion)
                                <p>{{ $justificacion->justificacion }}</p>
                            @endforeach
                            <p><strong>Resumen:</strong> {{$informe->protocolo->resumen}}</p>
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
