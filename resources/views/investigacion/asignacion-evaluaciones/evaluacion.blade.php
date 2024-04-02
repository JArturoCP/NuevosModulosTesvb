@extends('layouts.template')

@section('template_title')
    Evaluación de Informes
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
            <a class="nav-link active" data-toggle="pill" href="#tabInformesEvaluar">Informes a Evaluar</a>
        </li>
    </ul>

    <div class="tab-content">
        <div id="tabInformesEvaluar" class="tab-pane fade show active">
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
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalleEv{{ $loop->index }}" title="Ver detalles"><h6>Ver detalles</h6></button>
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-success rounded-0" title="Seguimientos" href="{{ url("seguimiento-protocolo", $informe->id_asigna_informes) }}">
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
                                        <p><strong>Investigador Encargado del Protocolo:</strong> {{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }} </p>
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
                                                    ->whereNull('inv_investigador_estudiante.deleted_at')
                                                    ->get();
                                                ?>
                                            @foreach($estudiantes as $estudiante)
                                                <p>{{ $estudiante->nombre ?? '' }} {{ $estudiante->apaterno ?? '' }} {{ $estudiante->amaterno ?? '' }}</p>
                                            @endforeach
                                        @else
                                            Sin investigador estudiante asignado
                                            @endif
                                            </p>
                                            <p><strong>Tipo de Informe:</strong> {{ $informe->tipoInforme->descripcion }}</p>
                                            <p><strong>Período de Inicio:</strong> {{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Período de Fin:</strong> {{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</p>
                                            <p><strong>Investigador Encargado del Comité:</strong> @if ($informe->asignacionInforme)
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
    </div>
@endsection
