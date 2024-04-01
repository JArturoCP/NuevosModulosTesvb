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
            <a class="nav-link" data-toggle="pill" href="#tabInformesCumplidos">Informes Cumplidos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesNoCumplidos">Informes No Cumplidos</a>
        </li>
    </ul>

    <div class="tab-content">
        <div id="tabInformesCumplidos" class="tab-pane container fade">
            @if (!is_null($informesCumplidos) && count($informesCumplidos) > 0)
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
                            <th>Ver Resultados</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($informesCumplidos as $informe)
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
                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles{{ $loop->index }}" title="Ver detalles">
                                        <h6>Ver detalles</h6>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes cumplidos
                    </div>
                </div>
            @endif
        </div>


        @foreach($informesCumplidos as $index => $informe)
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
                                        <h6>Preguntas:</h6>
                                        {{--Este foreach está iterando sobre la colección $valores[$informe->id_asigna_informes]. en su posicion id_asigna_informes.
                                        Para cada elemento en este array, se crea una nueva variable $valor que contiene el elemento actual de la iteración y toda su información.--}}
                                        @foreach($valores[$informe->id_asigna_informes] as $valor)
                                            <p>{{ $valor->descripcion }}</p>
                                        @endforeach
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Valores:</h6>
                                        @foreach($valores[$informe->id_asigna_informes] as $valor)
                                            <p>{{ $valor->valor }}</p>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div id="tabInformesNoCumplidos" class="tab-pane container fade">
            @if (!is_null($informesNoCumplidos) && count($informesNoCumplidos) > 0)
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
                            <th>Ver Resultados</th>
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
                                <td>
                                    <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles2{{ $loop->index }}" title="Ver detalles">
                                        <h6>Ver detalles</h6>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes no cumplidos
                    </div>
                </div>
            @endif
        </div>
    </div>

    @foreach($informesNoCumplidos as $index => $informe)
        <div class="modal fade" id="modalDetalles2{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalDetallesTitle{{$index}}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalDetalleTitle{{$index}}">{{$informe->protocolo->titulo}}</h5>
                        <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Preguntas:</h6>
                                    @foreach($valores[$informe->id_asigna_informes] as $key => $valor)
                                        <p>{{ $valor->descripcion }}</p>
                                    @endforeach
                                </div>
                                <div class="col-md-6">
                                    <h6>Valores:</h6>

                                    @foreach($valores[$informe->id_asigna_informes] as $valor)
                                        <p>{{ $valor->valor }}</p>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
