@extends('layouts.template')

@section('template_title')
    Evaluación de Protocolos
@endsection

@section('content')

<div class="container-fluid">

    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==5?"active":""):"active"}}" data-toggle="pill" href="#tabSinEvaluar">Listado de protocolos a evaluar</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==6?"active":""):""}}" data-toggle="pill" href="#tabEvaluados">Listado de protocolos evaluados</a>
        </li>
    </ul>

    <div class="tab-content">
        {{--SIN EVALUAR--}}
        <div class="tab-pane container {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==5?"active":"fade"):"active"}}" id="tabSinEvaluar">
            <div  class="row content-wrapper mt-4">

                    @if (count($protocolos)==null)
                        <div class="card col-12 mb-4 py-3 border-bottom-primary">
                            <div class="card-body text-center">
                                No Hay Protocolos Por Mostrar
                            </div>
                        </div>
                    @endif

                    @foreach($protocolos as $protocolo)
                            <div class="col-4">
                                <div class="card">
                                    <div class="card-header">
                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <a href="{{ route('investigacion-r-resultados-estructura.evaluacionProtocolo', $protocolo->id_protocolo) }}" class="btn btn-dark mt-3 mr-2 float-right" >
                                                    <i class="far fa-eye" title="Revision Evaluacion"></i>
                                                </a>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <a href="{{ route('investigacion-r-resultados-estructura.evaluacionProtocolo', $protocolo->id_protocolo) }}" class="btn btn-dark mt-3 mr-2 float-right" >
                                                    <i class="far fa-eye" title="Revision Evaluacion"></i>
                                                </a>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <a href="{{ route('investigacion-r-resultados-estructura.evaluacionProtocolo', $protocolo->id_protocolo) }}" class="btn btn-dark mt-3 mr-2 float-right" >
                                                    <i class="far fa-eye" title="Revision Evaluacion"></i>
                                                </a>
                                            @endif
                                        @endif--}}
                                        <h5 class="text-primary">{{$protocolo->titulo}}</h5>
                                        <div class="card-body">
                                            <b>Línea</b><p>{{$protocolo->linea->descripcion_l}}</p>
                                            <b>Fecha inicio</b><p>{{ucwords($protocolo->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                            <b>Fecha termino</b><p>{{ucwords($protocolo->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                            <b>Investigador responsable</b><p>{{$protocolo->investigadorResponsable->user->name ?? 'Sin datos registrados'}}</p>

                                            {{--  <div class="col-12 d-flex justify-content-center">
                                                <button type="submit" class="btn btn-primary mt-3 mr-2 float-right" title="Evaluar Protocolo">Evaluar</button>
                                                <br>
                                            </div>--}}
                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <a href="{{ route('investigacion-r-estructura.evaluacionProtocolo', $protocolo->id_protocolo) }}" class="btn btn-primary mt-3 mr-2 float-right" >
                                                        <i class="material-icons" title="Evaluar Protocolo">Evaluar</i>
                                                    </a>
                                                @endif
                                            @endif--}}

    <!--                                        Validacion ultima evaluacion-->

    <!--                                        End validacion ultima evaluacion-->

                                           {{-- @if($protocolo->asignacionEvaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-success">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-info">Correccion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-secondary">En correcciones</span></h5
                                                @else
                                                    <br><h5><span class="h2 p-2 text-white badge bg-primary">Listo para Evaluar</span></h5>
                                                @endif
                                            @else
                                                @if ($protocolo->asignacionEvaluacion == false)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-danger">No existe encargado de evaluacion</span></h5>
                                                @endif--}}


                                                    {{--@if ($protocolo->asignacionEvaluacion == false)
                                                        <br><h5><span class="h2 p-2 text-white badge bg-danger">No existe encargado de evaluacion</span></h5>
                                                    @elseif($protocolo->productosEsperados->count() == 0&&$protocolo->investigadores->count() == 0&&$protocolo->documento == null)
                                                        <h5><span class="h2 p-2 text-white badge bg-danger">El registro no se ha completado</span></h5>
                                                    @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                        <h5><span class="h2 p-2 text-white badge bg-danger">El registro no se ha completado</span></h5>
                                                    @else
                                                        <a href="{{ route('investigacion-r-estructura.evaluacionProtocolo', $protocolo->id_protocolo) }}" class="btn btn-primary mt-3 mr-2 float-right" >
                                                            <i class="material-icons" title="Evaluar Protocolo">Evaluar</i>
                                                        </a>
                                                    @endif--}}


                                                    <a href="{{route('investigacion-r-estructura.evaluacionProtocolo', $protocolo->id_protocolo)}}" class="btn btn-primary mt-3 mr-2 float-right" >
                                                        <i class="material-icons" title="Evaluar Protocolo">Evaluar</i>
                                                    </a>

                                        </div>
                                    </div>
                                </div>
                            </div>
                    @endforeach

            </div>
        </div>

        {{--EVALUADOS--}}
        <div class="tab-pane container {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==6?"active":"fade"):"fade"}}" id="tabEvaluados">
            <div class="row content-wrapper">
                @if($protocolosEvaluados->count()!=0)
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
                                <th class="text-center align-middle" style="max-width: 35%; min-width: 20%;">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($protocolosEvaluados as $protocolo)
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

                                            <a href="#" data-toggle="modal"
                                               data-target="#modal-productos-esperados-{{$protocolo->id_protocolo}}"
                                               title="Productos esperados"
                                               class="btn btn-success position-relative mx-1">
                                                <i class="fas fa-bookmark text-light">
                                                    @if($protocolo->productosEsperados->count() == 0)
                                                        <span
                                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.productos-esperados")

                                            <a class="btn btn-secondary" title="Imprimir informe" href="{{url("generarpdf/pdfEvaluacionProtocolo",$protocolo->id_protocolo)}}" target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                                    <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                                    <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @foreach($protocolosEvaluados as $index => $protocolo )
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
                @else
                    <div class="card col-12 mb-4 py-3 border-bottom-primary">
                        <div class="card-body text-center">
                            No Hay Protocolos Por Mostrar
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection



