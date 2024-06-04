@extends('layouts.template')

@section('template_title')
    Informes realizados
@endsection

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@endsection

@section('content')
    <div class="tab-pane fade show active">
        @if($protocolos->isEmpty())
            <div class="alert-info mb-4 py-3 rounded " style="width: 150%; background: #f8f9fc; color: black">
                <H4 class="ml-3"><strong>No tienes protocolos activos con informes realizados.</strong></H4>
            </div>
        @else
            <div class="alert-info mb-4 py-3 rounded " style="width: 150%; background: #f8f9fc; color: black">
                <H4 class="ml-3"><strong>Protocolos:</strong></H4>
            </div>
            <div class="accordion mt-4" id="accordionExample">
                @foreach($protocolos as $protocolo)
                    <div class="accordion-item" style="width: 150%">
                        <h2 class="accordion-header" id="heading{{$loop->iteration}}">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{$loop->iteration}}" aria-expanded="false" aria-controls="collapse{{$loop->iteration}}">
                                {{$protocolo->titulo}}
                            </button>
                        </h2>
                        <div id="collapse{{$loop->iteration}}" class="accordion-collapse collapse" aria-labelledby="heading{{$loop->iteration}}" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <table class="table table-striped table-bordered" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th>Tipo informe</th>
                                            <th>Fecha elaboración</th>
                                            <th>Estado</th>
                                            <th>Imprimir informe</th>
                                            <th>Detalles de evaluación</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($protocolo->informes as $informe)
                                            @php($bandera = true)
                                            <tr>
                                                <td>{{$informe->id_tipo_informe == 1 ? 'Trimestral' : 'Final'}}</td>
                                                <td>{{\Carbon\Carbon::parse($informe->fecha_elaboracion)->format('Y-m-d')}}</td>
                                                <td>
                                                    @if($informe->comentarios_eva->isEmpty())
                                                        Enviado
                                                        @php($bandera = false)
                                                    @else
                                                        @foreach($informe->comentarios_eva as $evaluacion)
                                                            @if($evaluacion->comentario == null)
                                                                Asignado para evaluación
                                                                @php($bandera = false)
                                                            @else
                                                                {{$evaluacion->id_resultado == 12 ? 'Cumplido' : 'No cumplido'}}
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
                                                    @if($bandera)
                                                        <button class="btn btn-warning" data-toggle="modal" data-target="#modalDetalles{{$informe->id_informe}}" title="Ver detalles">
                                                            Ver detalles
                                                        </button>

                                                        <div class="modal fade custom-modal" id="modalDetalles{{$informe->id_informe}}" tabindex="-1" role="dialog" aria-labelledby="modalDetallesTitle{{$informe->id_informe}}" aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="modalDetalleTitle{{$informe->id_informe}}">Resumen de evaluación</h5>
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
                                                                                        <td>{{$pregunta_eva->id_resultado == 10 ? 'Si' : 'No'}}</td>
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
                                                                                        <td>{{$comentario_eva->id_resultado == 12 ? 'Cumplio' : 'No cumplio'}}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    {{--
                                                        @can('Ver-Asignacion-Informe')
                                                            <a class="btn btn-secondary" title="Imprimir Resultado de evaluación" href="{{url("generarpdf/pdfevaluacion",$evaluacion->id_asigna_informes)}}" target="_blank">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                                                    <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                                                    <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                                                </svg>
                                                            </a>
                                                        @endcan
                                                    --}}
                                                    @else
                                                        El informe no se ha evaluado
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
