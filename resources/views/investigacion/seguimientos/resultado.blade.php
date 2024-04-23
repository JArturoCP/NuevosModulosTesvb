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
        .table-header-respuestas{
            background-color: #282727;
            color: white;
        }

        .table-header-preguntas{
            width: 500px;
        }

        .table-header-respuestas{
            width: 500px;
        }

        .table-header-valores{
            width: 10px;
        }

        .table-header-comentario,
        .table-header-resultado{
            background-color: #282727;
            color: white;
        }

        .table-header-comentario{
            width: 500px;
        }

        .table-header-resultado{
            width: 500px;
        }

        .custom-modal .modal-dialog {
            max-width: 85%;
        }

        .informe-cumplido {
            background-color: #28a745 !important;
        }

        .informe-no-cumplido {
            background-color: #dc3545 !important;
        }
    </style>
@endsection

@section('content')
    <div class="tab-pane fade show active">
        @if (!is_null($informesCumplidos) && count($informesCumplidos) > 0 || !is_null($informesNoCumplidos) && count($informesNoCumplidos) > 0)
            <div class="row pt-5 justify-content-end">
                @foreach($informesCumplidos as $informe)
                    <div class="col-12 mb-4">
                        <div class="table-header informe-cumplido" style="color: #fff; padding: 10px; border-top-left-radius: 5px; border-top-right-radius: 5px;">
                            <h5>{{ $informe->protocolo->titulo }}</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Investigador del Protocolo</th>
                                    <th>Tipo de Informe</th>
                                    <th>Período de Inicio</th>
                                    <th>Periodo Fin</th>
                                    <th>Ver Resultados</th>
                                    <th>Archivo de Resultados</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>{{ $informe->protocolo->titulo }}</td>
                                    <td>{{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }}</td>
                                    <td>{{ $informe->tipoInforme->descripcion }}</td>
                                    <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                    <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                    <td>
                                        <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles{{ $loop->index }}" title="Ver detalles">
                                            <h6>Ver detalles</h6>
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-secondary" title="Imprimir informe" href="{{url("generarpdf/pdfevaluacion",126)}}" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                                <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                                <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

                @foreach($informesNoCumplidos as $informe)
                    <div class="col-12 mb-4">
                        <div class="table-header informe-no-cumplido" style="color: #fff; padding: 10px; border-top-right-radius-radius: 5px; border-top-right-radius: 5px;">
                            <h5>{{ $informe->protocolo->titulo }}</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Investigador del Protocolo</th>
                                    <th>Tipo de Informe</th>
                                    <th>Período de Inicio</th>
                                    <th>Periodo Fin</th>
                                    <th>Ver Resultados</th>
                                    <th>Archivo de Resultados</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>{{ $informe->protocolo->titulo }}</td>
                                    <td>{{ $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre }}</td>
                                    <td>{{ $informe->tipoInforme->descripcion }}</td>
                                    <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                    <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                    <td>
                                        <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles2{{ $loop->index }}" title="Ver detalles">
                                            <h6>Ver detalles</h6>
                                        </button>
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-secondary" title="Imprimir informe" href="{{url("generarpdf/pdfevaluacion",126)}}" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                                <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                                <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card col-12 mb-4 py-3 border-bottom-primary">
                <div class="card-body text-center">
                    No hay informes
                </div>
            </div>
        @endif
    </div>

    @foreach($informesCumplidos as $index => $informe)
        <div class="modal fade custom-modal" id="modalDetalles{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalDetallesTitle{{$index}}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalDetalleTitle{{ $index }}">{{ $informe->protocolo->titulo }}</h5>
                        <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th scope="col" class="table-header-preguntas">Preguntas</th>
                                    <th scope="col" class="table-header-respuestas">Respuestas</th>
                                    <th scope="col" class="table-header-valores">Valores</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($valores[$informe->id_asigna_informes] as $valor)
                                    <tr>
                                        <td>{{ $valor->pregunta }}</td>
                                        <td>{{ $valor->valor }}</td>
                                        <td>{{ $valor->respuesta }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <thead>
                                <tr>
                                    <th scope="col" class="table-header-comentario">Comentario</th>
                                    <th scope="col" class="table-header-resultado">Resultado</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($comentariosConsulta[$informe->id_asigna_informes] as $comentario)
                                    <tr>
                                        <td>{{ $comentario->comentario }}</td>
                                        <td>{{ $comentario->resultado_descripcion }}</td>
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

    @foreach($informesNoCumplidos as $index => $informe)
        <div class="modal fade custom-modal" id="modalDetalles2{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalDetallesTitle{{$index}}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalDetalleTitle{{ $index }}">{{ $informe->protocolo->titulo }}</h5>
                        <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered">
                                <thead>
                                <tr>
                                    <th scope="col" class="table-header-preguntas">Preguntas</th>
                                    <th scope="col" class="table-header-respuestas">Respuestas</th>
                                    <th scope="col" class="table-header-valores">Valores</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($valores[$informe->id_asigna_informes] as $valor)
                                    <tr>
                                        <td>{{ $valor->pregunta }}</td>
                                        <td>{{ $valor->valor }}</td>
                                        <td>{{ $valor->respuesta }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <thead>
                                <tr>
                                    <th scope="col" class="table-header-comentario">Comentario</th>
                                    <th scope="col" class="table-header-resultado">Resultado</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($comentariosConsulta[$informe->id_asigna_informes] as $comentario)
                                    <tr>
                                        <td>{{ $comentario->comentario }}</td>
                                        <td>{{ $comentario->resultado_descripcion }}</td>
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

@endsection
