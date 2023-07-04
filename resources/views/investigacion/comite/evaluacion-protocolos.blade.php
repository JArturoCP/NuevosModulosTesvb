@extends('layouts.template')

@section('template_title')
    Evaluación de Protocolos
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span id="card_title">
                    {{ __('Listado de Protocolos a Evaluar') }}
                </span>
            </div>
        </div>

        <div class="card-body">
             <div class="row">

                @if (count($protocolos)==null)
                    <div class="card col-12 mb-4 py-3 border-bottom-primary">
                        <div class="card-body text-center">
                            No Hay Protocolos Por Mostrar
                        </div>
                    </div>
                @endif

                @foreach($protocolos as $protocolo)
                    @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                        @php
                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                        @endphp
                        @if($ultimaEvaluacion->id_resultado==8)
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

                                    @foreach ($investigadores as $investigador)
                                            @if ($protocolo->asignacionEvaluacion == true)
                                                @if($protocolo->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                                    <b>Evaluador Responsable</b><p>{{$investigador->investigador->user->name ?? 'Sin registros'}}</p>
                                                @endif
                                            @endif
                                    @endforeach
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
                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <br><h5><span class="h2 p-2 text-white badge bg-success">Aceptado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <br><h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 3)
                                                <br><h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <br><h5><span class="h2 p-2 text-white badge bg-info">Correccion</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 5)
                                                <br><h5><span class="h2 p-2 text-white badge bg-secondary">En correcciones</span></h5
                                            @else
                                                <br><h5><span class="h2 p-2 text-white badge bg-primary">Listo para Evaluar</span></h5>
                                            @endif
                                        @else
                                            @if ($protocolo->asignacionEvaluacion == false)
                                                <br><h5><span class="h2 p-2 text-white badge bg-danger">No existe encargado de evaluacion</span></h5>
                                            @endif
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

                                        @endif
                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 8)
                                                <a href="{{route('investigacion-r-estructura.evaluacionProtocolo', $protocolo->id_protocolo)}}" class="btn btn-primary mt-3 mr-2 float-right" >
                                                    <i class="material-icons" title="Evaluar Protocolo">Evaluar</i>
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
@endsection

