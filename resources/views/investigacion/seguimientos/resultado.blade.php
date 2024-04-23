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
            background-color: #f8f9fa;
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

        .table-responsive {
            overflow-y: auto;
            max-height: 400px;
            padding: 10px;
            border-radius: 5px;
        }

        .table-header-preguntas,
        .table-header-valores,
        .table-header-respuestas {
            background-color: #282727;
            color: white;
        }

        .table-header-preguntas {
            width: 500px;
        }

        .table-header-respuestas {
            width: 500px;
        }

        .table-header-valores {
            width: 10px;
        }

        .table-header-comentario,
        .table-header-resultado {
            background-color: #282727;
            color: white;
        }

        .table-header-comentario {
            width: 500px;
        }

        .table-header-resultado {
            width: 500px;
        }

        .custom-modal .modal-dialog {
            max-width: 85%;
        }

        .informe-cumplido {
            background-color: #3fc45c !important;
        }

        .informe-no-cumplido {
            background-color: #a3a3a3 !important;
        }
    </style>

@endsection

@section('content')
    <div class="tab-pane fade show active">
        @if($protocolos->isEmpty())
            <div class="card col-12 mb-4 py-3 border-bottom-primary">
                <div class="card-body text-center">
                    No hay informes realizados en este periodo.
                </div>
            </div>
        @else
            <table id="table-aspectos" class="table table-striped table-bordered">
                <thead>
                <tr>
                    <th>Protocolo</th>
                    <th>Tipo informe</th>
                    <th>Fecha elaboración</th>
                    <th>Estado</th>
                    <th>Imprimir informe</th>
                    <th>Detalles de evaluación</th>
                    <th>Detalles</th>
                </tr>
                </thead>
                <tbody>
                @foreach($protocolos as $protocolo)
                    @foreach($protocolo->informes as $informe)
                        <tr>
                            <td>Protocolo: {{$protocolo->titulo}}</td>
                            <td>{{$informe->id_tipo_informe == 1 ? 'Trimestral' : 'Final'}}</td>
                            <td>{{\Carbon\Carbon::parse($informe->fecha_elaboracion)->format('Y-m-d')}}</td>
                            <td>
                                @if($informe->comentarios_eva->isEmpty())
                                    Enviado
                                @else
                                    @foreach($informe->comentarios_eva as $evaluacion)
                                        @if($evaluacion->comentario == null)
                                            Enviado
                                        @else
                                            {{$evaluacion->id_resultado == 3 ? 'Cumplido' : 'No cumplido'}}
                                        @endif
                                    @endforeach
                                @endif
                            </td>
                            <td class="align-intem-center">
                                <a class="btn btn-secondary" title="Imprimir informe" href="{{url("generarpdf/pdfinforme",$informe->id_informe)}}" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                        <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                        <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                    </svg>
                                </a>
                            </td>
                            <td>
                                @foreach($informe->comentarios_eva as $evaluacion)
                                    @if($evaluacion->comentario != null)
                                        <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles{{ $loop->index }}" title="Ver detalles">
                                            Ver detalles
                                        </button>
                                        @can('Ver-Asignacion-Informe')
                                            <a class="btn btn-secondary" title="Imprimir Resultado de evaluación" href="{{url("generarpdf/pdfevaluacion",$evaluacion->id_asigna_informes)}}" target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                                    <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                                    <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                                </svg>
                                            </a>
                                        @endcan
                                    @endif
                                @endforeach
                            </td>
                            <td><div class="btn-primary"> Ver detalles</div> </td>
                        </tr>
                    @endforeach
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @foreach($protocolos as $protocolo)
        @foreach($protocolo->informes as $index => $informe)
            <div class="modal fade custom-modal" id="modalDetalles{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalDetallesTitle{{$index}}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalDetalleTitle{{ $index }}">Resumen de evaluación</h5>
                            <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="table-header-preguntas" style="max-width: 40%; min-width: 40%;">Preguntas</th>
                                        <th scope="col" class="table-header-respuestas" style="max-width: 50%; min-width: 50%;">Respuestas</th>
                                        <th scope="col" class="table-header-valores" style="max-width: 10%; min-width: 10%;">Valores</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($informe->preguntas_eva as $pregunta_eva)
                                        <tr>
                                            <td>{{$pregunta_eva->descripcion}}</td>
                                            <td>{{$pregunta_eva->valor}}</td>
                                            <td>{{$pregunta_eva->id_resultado == 1 ? 'Si' : 'No'}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <table class="table table-striped table-bordered">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="table-header-comentario" style="max-width: 90%; min-width: 90%;">Comentario</th>
                                        <th scope="col" class="table-header-resultado" style="max-width: 10%; min-width: 10%;">Resultado</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($informe->comentarios_eva as $comentario_eva)
                                        <tr>
                                            <td>{{$comentario_eva->comentario}}</td>
                                            <td>{{$comentario_eva->id_resultado == 3 ? 'Cumplio' : 'No cumplio'}}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready( function () {
            $('#table-aspectos').DataTable({
                pageLength : 10,
                lengthMenu: [[5, 10, 20, -1], [10, 15, 20, 'All']],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
            });
        });
    </script>
@endpush
