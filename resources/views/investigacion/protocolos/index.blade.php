@extends('layouts.template')

@section('template_title')
    Protocolos
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

{{--@if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('comite'))--}}

    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="pill" href="#tabRegistroProtocolo">Registro protocolos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabProtocoloEvaluacion">En evaluación</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabProtocoloAceptadoCambios">Aceptados con cambios</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabProtocoloAceptado">Aceptados</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabProtocoloRechazado">Rechazados</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabProtocoloReactivados">Reactivados</a>
        </li>
    </ul>

<!--Tab Panes-->
    <div class="tab-content">
        <div class="tab-pane container active" id="tabRegistroProtocolo">

            <div class="col-sm-12 col-md-12 text-right mb-2">
            @if($convocatoria == true)
            <div class="col-sm-12 col-md-12 text-right mb-2">
                <button type="button" id="botonmodal_protocolo" data-toggle="modal" title="Agregar nuevo protocolo"  data-target="#modal-protocolo" class="btn btn-primary btn-rounded btn-icon">
                    <i class="fas fa-plus-circle"></i> Agregar
                </button>
            </div>
            @endif
            </div>
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif

            <div class="row content-wrapper">
                @foreach ($protocolos as $protocolo)
                    @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                    @else
                    @if($protocolo->asignacionEvaluacion==null || $protocolo->asignacionEvaluacion!=null)
                            <div class="col-md-4 mb-5 ">
                                <div class="card card-user border-bottom-primary" >
                                    <div  class="card-body" title="{{$protocolo->titulo}}">
                                        <div class="text-right">
                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                    <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                    <h5><span class="h2 p-2 text-white badge bg-success">Correcion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6)
                                                    <h5><span class ="h2 p-2 text-white badge bg-success">Registro completo</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 7)
                                                    <h5><span class="h2 p-2 text-white badge bg-secondary">Registro incompleto</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                                @endif
                                            @else

                                            @endif--}}


                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @endif
                                            @endif--}}

                                        </div>
                                        {{--@if($protocolo->productosEsperados->count()==0)
                                        @endif--}}


                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                          {{--  @if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success"></span></h5>
                                            @endif--}}
                                        @else
                                            @if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>

                                                {{-- @else($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                                            <h5><span class="h2 p-2 text-white badge bg-success">Aceptado con Cambios</span></h5>--}}
                                            @endif

                                        @endif

                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>

                                                {{--@if($convocatoria==false)
                                                    <form action="{{ route('investigacion-r-estructura.convocatoriaTerminada', $protocolo->id_protocolo) }}" method="POST" class="">
                                                        @csrf
                                                        @if($protocolo->asignacionEvaluacion)
                                                            <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                                        @endif
                                                    </form>
                                                @endif--}}

                                            @elseif($ultimaEvaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif

                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif--}}
                                        {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}


                                        <div class="row no-gutters align-items-center mt-2">
                                            <div class="col mr-2">
                                                <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                                                <div class="text-md text-primary mb-1">Clave Registro:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                                                </div>
                                                <div class="text-md text-primary mb-1">Linea:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Inicio:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Termino:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Resumen:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Boton Enviar a evaluacion-->
                                    @if($protocolo->productosEsperados->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan productos" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan actividades" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->documento == null)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Falta documento" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->investigadores->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion == false)
                                        <form action="" class="">
                                            <h6 class="ml-4 text-danger float-left">*Falta asignar evaluador*</h6>
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan evaluador" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                        @php
                                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                        @endphp
                                        @if($ultimaEvaluacion->id_resultado!=8 && $ultimaEvaluacion->id_resultado!=3 && $ultimaEvaluacion->id_resultado != 1 )
                                            <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="">
                                                @csrf
                                                @if($protocolo->asignacionEvaluacion)
                                                    <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                                @endif


                                                <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="enviar-a-evaluacion">Enviar</i></button>
                                            </form>
                                        @endif
                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if( $ultimaEvaluacion->id_resultado == 8 ||  $ultimaEvaluacion->id_resultado == 2)
                                            @else

                        <!--                        <form action="" class="">
                                                    <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                                </form>-->
                                            @endif
                                        @endif--}}

                                    @else
                                        <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                            @csrf
                                            @if($protocolo->asignacionEvaluacion)
                                                <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                            @endif
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                        </form>
                                    @endif
                                    <!--                <button type="submit" id="table-esctructura" class="btn btn-primary">
                                <span class="text ">Guardar</span>
                                </button>-->

                                    <div class="card-footer {{--{{$protocolo->registroCmpleto ? '' : 'bg-gradient-danger'}}--}}">
                                        <div class="justify-content-end row">
                                            <!--Botones-->
                                            @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @php
                                                    $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                @endphp
                                                @if($ultimaEvaluacion->id_resultado == 1  || $ultimaEvaluacion->id_resultado == 2)
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}" title="Tarjeta Técnica" class="btn btn-light position-relative mx-1">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                    @include("investigacion.protocolos.tarjeta-tecnica")
                                                @endif
                                            @endif


                                            <a href="#" data-toggle = "modal" data-target = "#modal-productos-esperados-{{$protocolo->id_protocolo}}" title="Productos esperados" class="btn btn-success position-relative mx-1">
                                                <i class="fas fa-bookmark text-light">
                                                    @if($protocolo->productosEsperados->count() == 0)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.productos-esperados")

                                            <a href="#" data-toggle = "modal" data-target = "#modal-investigadores-{{$protocolo->id_protocolo}}" title="Investigadores" class="btn btn-warning position-relative mx-1">
                                                <i class="fas fa-users text-light">
                                                    @if($protocolo->investigadores->count() == 0 )
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.investigadores")


                                            <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}" class="btn btn-primary position-relative" >
                                                <i class="material-icons" title="Actividades"><i class="fas fa-clipboard"></i>
                                                    @if($protocolo->actividadesPorMesesRegistradas == false)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>

                                            <!--Componente documento-->
                                            @include('investigacion.componentes.documentos',
                                                ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                                    'propietario_id' => $protocolo->id_protocolo,
                                                    'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                                    'propietario' => $protocolo,
                                                    'evaluacion' => true,
                                                    'registro' => true])

                                            <!--End componente documento-->

                                            @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado = 2))
                                                @if($protocolo->asignacionEvaluacion)
                                                    @php
                                                        $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                    @endphp

                                                    @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                                                        <a href="#" data-toggle = "modal" data-target = "#modal-edit-{{$protocolo->id_protocolo}}"  title="Editar" class="btn btn-success mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                        @include("investigacion.protocolos.edit")
                                                        <form action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
                                                @endif
                                            @endif
                                            @if($protocolo->asignacionEvaluacion == null)
                                                <a href="#" data-toggle = "modal" data-target = "#modal-edit-{{$protocolo->id_protocolo}}"  title="Editar" class="btn btn-success mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                @include("investigacion.protocolos.edit")
                                                <form action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                </form>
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
        <div class="tab-pane container fade" id="tabProtocoloEvaluacion">
            <br>
            <br>
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif
            <div class="row content-wrapper">
                @foreach ($protocolos as $protocolo)
                    @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                        @php
                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                        @endphp
                        @if($ultimaEvaluacion->id_resultado == 8)
                            <div class="col-md-4 mb-5 ">
                                <div class="card card-user border-bottom-primary" >
                                    <div  class="card-body" title="{{$protocolo->titulo}}">
                                        <div class="text-right">

                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                    <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                    <h5><span class="h2 p-2 text-white badge bg-success">Correcion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6)
                                                    <h5><span class ="h2 p-2 text-white badge bg-success">Registro completo</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 7)
                                                    <h5><span class="h2 p-2 text-white badge bg-secondary">Registro incompleto</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>
                                                                                                    @endif
                                                @else

                                            @endif--}}


                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @endif
                                            @endif--}}

                                        </div>
                                        {{--@if($protocolo->productosEsperados->count()==0)
                                        @endif--}}


                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            {{--@if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success"></span></h5>
                                            @endif--}}
                                        @else
                                            @if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>

                                                {{-- @else($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                                            <h5><span class="h2 p-2 text-white badge bg-success">Aceptado con Cambios</span></h5>--}}
                                            @endif

                                        @endif

                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif

                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif--}}
                                        {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}


                                        <div class="row no-gutters align-items-center mt-2">
                                            <div class="col mr-2">
                                                <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                                                <div class="text-md text-primary mb-1">Clave Registro:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                                                </div>
                                                <div class="text-md text-primary mb-1">Linea:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Inicio:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Termino:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Resumen:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Boton Enviar a evaluacion-->
                                    @if($protocolo->productosEsperados->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan productos" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan actividades" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->documento == null)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Falta documento" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->investigadores->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion == false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                        @php
                                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                        @endphp
                                        @if($ultimaEvaluacion->id_resultado!=8 && $ultimaEvaluacion->id_resultado!=3 && $ultimaEvaluacion->id_resultado != 1 )
                                            <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="">
                                                @csrf
                                                @if($protocolo->asignacionEvaluacion)
                                                    <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                                @endif
                                                <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                            </form>
                                        @endif
                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if( $ultimaEvaluacion->id_resultado == 8 ||  $ultimaEvaluacion->id_resultado == 2)
                                            @else

                        <!--                        <form action="" class="">
                                                    <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                                </form>-->
                                            @endif
                                        @endif--}}
                                    @else
                                        <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                            @csrf
                                            @if($protocolo->asignacionEvaluacion)
                                                <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                            @endif
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                        </form>
                                    @endif
                                    <!--                <button type="submit" id="table-esctructura" class="btn btn-primary">
                    <span class="text ">Guardar</span>
                    </button>-->

                                    <div class="card-footer {{--{{$protocolo->registroCmpleto ? '' : 'bg-gradient-danger'}}--}}">
                                        <div class="justify-content-end row">
                                            <!--Botones-->
                                            @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @php
                                                    $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                @endphp
                                                @if($ultimaEvaluacion->id_resultado == 1  || $ultimaEvaluacion->id_resultado == 2)
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}" title="Tarjeta Técnica" class="btn btn-light position-relative mx-1">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                    @include("investigacion.protocolos.tarjeta-tecnica")
                                                @endif
                                            @endif


                                            <a href="#" data-toggle = "modal" data-target = "#modal-productos-esperados-{{$protocolo->id_protocolo}}" title="Productos esperados" class="btn btn-success position-relative mx-1">
                                                <i class="fas fa-bookmark text-light">
                                                    @if($protocolo->productosEsperados->count() == 0)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.productos-esperados")

                                            <a href="#" data-toggle = "modal" data-target = "#modal-investigadores-{{$protocolo->id_protocolo}}" title="Investigadores" class="btn btn-warning position-relative mx-1">
                                                <i class="fas fa-users text-light">
                                                    @if($protocolo->investigadores->count() == 0 )
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.investigadores")


                                            <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}" class="btn btn-primary position-relative" >
                                                <i class="material-icons" title="Actividades"><i class="fas fa-clipboard"></i>
                                                    @if($protocolo->actividadesPorMesesRegistradas == false)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>

                                            <!--Componente documento-->
                                            @include('investigacion.componentes.documentos',
                                                ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                                    'propietario_id' => $protocolo->id_protocolo,
                                                    'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                                    'propietario' => $protocolo,
                                                    'evaluacion' => true,
                                                    'registro' => true])

                                            <!--End componente documento-->

                                            @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado = 2))
                                                @if($protocolo->asignacionEvaluacion)
                                                    @php
                                                        $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                    @endphp

                                                    @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                                                        <a href="#" data-toggle = "modal" data-target = "#modal-edit-{{$protocolo->id_protocolo}}"  title="Editar" class="btn btn-success mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                        @include("investigacion.protocolos.edit")
                                                        <form action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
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

<!--        Tab ProtocolosReactivados-->
        <div class="tab-pane container fade" id="tabProtocoloReactivados">
            <br>
            <br>
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif
            <div class="row content-wrapper">
                @foreach ($protocolos as $protocolo)
                    @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                        @php
                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                        @endphp
                        @if($ultimaEvaluacion->id_resultado == 9)
                            <div class="col-md-4 mb-5 ">
                                <div class="card card-user border-bottom-primary" >
                                    <div  class="card-body" title="{{$protocolo->titulo}}">
                                        <div class="text-right">

                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                    <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                    <h5><span class="h2 p-2 text-white badge bg-success">Correcion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6)
                                                    <h5><span class ="h2 p-2 text-white badge bg-success">Registro completo</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 7)
                                                    <h5><span class="h2 p-2 text-white badge bg-secondary">Registro incompleto</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>
                                                                                                    @endif
                                                @else

                                            @endif--}}


                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @endif
                                            @endif--}}

                                        </div>
                                        {{--@if($protocolo->productosEsperados->count()==0)
                                        @endif--}}


                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            {{--@if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success"></span></h5>
                                            @endif--}}
                                        @else
                                            @if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>

                                                {{-- @else($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                                            <h5><span class="h2 p-2 text-white badge bg-success">Aceptado con Cambios</span></h5>--}}
                                            @endif

                                        @endif

                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #f26522">Reactivado</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif

                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif--}}
                                        {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}


                                        <div class="row no-gutters align-items-center mt-2">
                                            <div class="col mr-2">
                                                <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                                                <div class="text-md text-primary mb-1">Clave Registro:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                                                </div>
                                                <div class="text-md text-primary mb-1">Linea:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Inicio:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Termino:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Resumen:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Boton Enviar a evaluacion-->
                                    @if($protocolo->productosEsperados->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan productos" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan actividades" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->documento == null)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Falta documento" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->investigadores->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion == false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                        @php
                                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                        @endphp
                                        @if($ultimaEvaluacion->id_resultado!=8 && $ultimaEvaluacion->id_resultado!=3 && $ultimaEvaluacion->id_resultado != 1 )
                                            <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="">
                                                @csrf
                                                @if($protocolo->asignacionEvaluacion)
                                                    <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                                @endif
                                                <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                            </form>
                                        @endif
                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if( $ultimaEvaluacion->id_resultado == 8 ||  $ultimaEvaluacion->id_resultado == 2)
                                            @else

                        <!--                        <form action="" class="">
                                                    <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                                </form>-->
                                            @endif
                                        @endif--}}
                                    @else
                                        <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                            @csrf
                                            @if($protocolo->asignacionEvaluacion)
                                                <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                            @endif
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                        </form>
                                    @endif
                                    <!--                <button type="submit" id="table-esctructura" class="btn btn-primary">
                    <span class="text ">Guardar</span>
                    </button>-->

                                    <div class="card-footer {{--{{$protocolo->registroCmpleto ? '' : 'bg-gradient-danger'}}--}}">
                                        <div class="justify-content-end row">
                                            <!--Botones-->
                                            @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @php
                                                    $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                @endphp
                                                @if($ultimaEvaluacion->id_resultado == 1  || $ultimaEvaluacion->id_resultado == 2)
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}" title="Tarjeta Técnica" class="btn btn-light position-relative mx-1">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                    @include("investigacion.protocolos.tarjeta-tecnica")
                                                @endif
                                            @endif


                                            <a href="#" data-toggle = "modal" data-target = "#modal-productos-esperados-{{$protocolo->id_protocolo}}" title="Productos esperados" class="btn btn-success position-relative mx-1">
                                                <i class="fas fa-bookmark text-light">
                                                    @if($protocolo->productosEsperados->count() == 0)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.productos-esperados")

                                            <a href="#" data-toggle = "modal" data-target = "#modal-investigadores-{{$protocolo->id_protocolo}}" title="Investigadores" class="btn btn-warning position-relative mx-1">
                                                <i class="fas fa-users text-light">
                                                    @if($protocolo->investigadores->count() == 0 )
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.investigadores")


                                            <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}" class="btn btn-primary position-relative" >
                                                <i class="material-icons" title="Actividades"><i class="fas fa-clipboard"></i>
                                                    @if($protocolo->actividadesPorMesesRegistradas == false)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>

                                            <!--Componente documento-->
                                            @include('investigacion.componentes.documentos',
                                                ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                                    'propietario_id' => $protocolo->id_protocolo,
                                                    'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                                    'propietario' => $protocolo,
                                                    'evaluacion' => true,
                                                    'registro' => true])

                                            <!--End componente documento-->

                                            @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado = 2))
                                                @if($protocolo->asignacionEvaluacion)
                                                    @php
                                                        $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                    @endphp

                                                    @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                                                        <a href="#" data-toggle = "modal" data-target = "#modal-edit-{{$protocolo->id_protocolo}}"  title="Editar" class="btn btn-success mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                        @include("investigacion.protocolos.edit")
                                                        <form action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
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
<!--        End Tab ProtocolosReactivados-->

<!--        Tab ProtocolosAceptadosconCambios-->
        <div class="tab-pane container fade" id="tabProtocoloAceptadoCambios">
            <br>
            <br>
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif
            <div class="row content-wrapper">
                @foreach ($protocolos as $protocolo)
                    @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                        @php
                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                        @endphp
                        @if($ultimaEvaluacion->id_resultado == 2)
                            <div class="col-md-4 mb-5 ">
                                <div class="card card-user border-bottom-primary" >
                                    <div  class="card-body" title="{{$protocolo->titulo}}">
                                        <div class="text-right">

                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                    <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                    <h5><span class="h2 p-2 text-white badge bg-success">Correcion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6)
                                                    <h5><span class ="h2 p-2 text-white badge bg-success">Registro completo</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 7)
                                                    <h5><span class="h2 p-2 text-white badge bg-secondary">Registro incompleto</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                                @endif
                                            @else

                                            @endif--}}


                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @endif
                                            @endif--}}

                                        </div>
                                        {{--@if($protocolo->productosEsperados->count()==0)
                                        @endif--}}


                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            {{--@if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success"></span></h5>
                                            @endif--}}
                                        @else
                                            @if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>

                                                {{-- @else($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                                            <h5><span class="h2 p-2 text-white badge bg-success">Aceptado con Cambios</span></h5>--}}
                                            @endif

                                        @endif

                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif

                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif--}}
                                        {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}


                                        <div class="row no-gutters align-items-center mt-2">
                                            <div class="col mr-2">
                                                <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                                                <div class="text-md text-primary mb-1">Clave Registro:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                                                </div>
                                                <div class="text-md text-primary mb-1">Linea:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Inicio:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Termino:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Resumen:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Boton Enviar a evaluacion-->
                                    @if($protocolo->productosEsperados->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan productos" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan actividades" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->documento == null)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Falta documento" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->investigadores->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion == false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                        @php
                                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                        @endphp
                                        @if($ultimaEvaluacion->id_resultado!=8 && $ultimaEvaluacion->id_resultado!=3 && $ultimaEvaluacion->id_resultado != 1 )
                                            <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                                @csrf
                                                @if($protocolo->asignacionEvaluacion)
                                                    <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                                @endif
                                                <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                            </form>
                                        @endif
                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if( $ultimaEvaluacion->id_resultado == 8 ||  $ultimaEvaluacion->id_resultado == 2)
                                            @else

                        <!--                        <form action="" class="">
                                                    <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                                </form>-->
                                            @endif
                                        @endif--}}
                                    @else
                                        <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                            @csrf
                                            @if($protocolo->asignacionEvaluacion)
                                                <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                            @endif
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                        </form>
                                    @endif
                                    <!--                <button type="submit" id="table-esctructura" class="btn btn-primary">
                    <span class="text ">Guardar</span>
                    </button>-->

                                    <div class="card-footer {{--{{$protocolo->registroCmpleto ? '' : 'bg-gradient-danger'}}--}}">
                                        <div class="justify-content-end row">
                                            <!--Botones-->
                                            @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @php
                                                    $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                @endphp
                                                @if($ultimaEvaluacion->id_resultado == 1  || $ultimaEvaluacion->id_resultado == 2)
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}" title="Tarjeta Técnica" class="btn btn-light position-relative mx-1">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                    @include("investigacion.protocolos.tarjeta-tecnica")
                                                @endif
                                            @endif


                                            <a href="#" data-toggle = "modal" data-target = "#modal-productos-esperados-{{$protocolo->id_protocolo}}" title="Productos esperados" class="btn btn-success position-relative mx-1">
                                                <i class="fas fa-bookmark text-light">
                                                    @if($protocolo->productosEsperados->count() == 0)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.productos-esperados")

                                            <a href="#" data-toggle = "modal" data-target = "#modal-investigadores-{{$protocolo->id_protocolo}}" title="Investigadores" class="btn btn-warning position-relative mx-1">
                                                <i class="fas fa-users text-light">
                                                    @if($protocolo->investigadores->count() == 0 )
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.investigadores")


                                            <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}" class="btn btn-primary position-relative" >
                                                <i class="material-icons" title="Actividades"><i class="fas fa-clipboard"></i>
                                                    @if($protocolo->actividadesPorMesesRegistradas == false)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>

                                            <!--Componente documento-->
                                            @include('investigacion.componentes.documentos',
                                                ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                                    'propietario_id' => $protocolo->id_protocolo,
                                                    'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                                    'propietario' => $protocolo,
                                                    'evaluacion' => true,
                                                    'registro' => true])

                                            <!--End componente documento-->

                                            @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado = 2))
                                                @if($protocolo->asignacionEvaluacion)
                                                    @php
                                                        $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                    @endphp

                                                    @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                                                        <a href="#" data-toggle = "modal" data-target = "#modal-edit-{{$protocolo->id_protocolo}}"  title="Editar" class="btn btn-success mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                        @include("investigacion.protocolos.edit")
                                                        <form action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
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
<!--        End Tab ProtocolosAceptadosconCambios-->
<!--        Tab ProtocolosAceptados-->
        <div class="tab-pane container fade" id="tabProtocoloAceptado">
            <br>
            <br>
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif
            <div class="row content-wrapper">

                @foreach ($combinedResults as $itemcomb)

                    @csrf
                    @if($itemcomb->asignacionEvaluacion && $itemcomb->asignacionEvaluacion->evaluacion)
                        @php
                            $ultimaEvaluacion = $itemcomb->asignacionEvaluacion->evaluacion()->latest()->first();
                        @endphp
                        @if($ultimaEvaluacion->id_resultado == 1)
                            <div class="col-md-4 mb-5 ">
                                <div class="card card-user border-bottom-primary" >
                                    <div  class="card-body" title="{{$itemcomb->titulo}}">
                                        <div class="text-right">

                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                    <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                    <h5><span class="h2 p-2 text-white badge bg-success">Correcion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6)
                                                    <h5><span class ="h2 p-2 text-white badge bg-success">Registro completo</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 7)
                                                    <h5><span class="h2 p-2 text-white badge bg-secondary">Registro incompleto</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                                @endif
                                            @else

                                            @endif--}}


                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @endif
                                            @endif--}}

                                        </div>
                                        {{--@if($protocolo->productosEsperados->count()==0)
                                        @endif--}}


                                        @if($itemcomb->asignacionEvaluacion && $itemcomb->asignacionEvaluacion->evaluacion)
                                            {{--@if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success"></span></h5>
                                            @endif--}}
                                        @else
                                            @if($itemcomb->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($itemcomb->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($itemcomb->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($itemcomb->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>

                                                {{-- @else($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                                            <h5><span class="h2 p-2 text-white badge bg-success">Aceptado con Cambios</span></h5>--}}
                                            @endif

                                        @endif

                                        @if($itemcomb->asignacionEvaluacion && $itemcomb->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $itemcomb->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif

                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>

                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif--}}
                                        {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}


                                        <div class="row no-gutters align-items-center mt-2">
                                            <div class="col mr-2">
                                                <h4 class="title mt-3 text-primary">{{$itemcomb->titulo}}</h4>
                                                <div class="text-md text-primary mb-1">Clave Registro:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$itemcomb->clave_registro}}</span>
                                                </div>
                                                <div class="text-md text-primary mb-1">Linea:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$itemcomb->linea->descripcion_l}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Inicio:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($itemcomb->f_inicio))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Termino:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($itemcomb->f_fin))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Resumen:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{$itemcomb->resumen}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Boton Enviar a evaluacion-->
                                    @if($itemcomb->productosEsperados->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan productos" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($itemcomb->actividadesPorMesesRegistradas==false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan actividades" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($itemcomb->documento == null)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Falta documento" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($itemcomb->investigadores->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($itemcomb->asignacionEvaluacion == false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($itemcomb->asignacionEvaluacion && $itemcomb->asignacionEvaluacion->evaluacion)

                                        @php
                                            $ultimaEvaluacion = $itemcomb->asignacionEvaluacion->evaluacion()->latest()->first();
                                        @endphp
                                        @if($ultimaEvaluacion->id_resultado!=8 && $ultimaEvaluacion->id_resultado!=3 && $ultimaEvaluacion->id_resultado != 1 )
                                            <form action="{{ route('investigacion-r-estructura.resultadosestructura', $itemcomb->id_protocolo) }}" method="POST" class="">
                                                @csrf
                                                @if($itemcomb->asignacionEvaluacion)
                                                    <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$itemcomb->asignacionEvaluacion['id_asignaeva']}}">
                                                @endif
                                                <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                            </form>
                                        @endif
                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if( $ultimaEvaluacion->id_resultado == 8 ||  $ultimaEvaluacion->id_resultado == 2)
                                            @else

                        <!--                        <form action="" class="">
                                                    <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                                </form>-->
                                            @endif
                                        @endif--}}
                                    @else
                                        <form action="{{ route('investigacion-r-estructura.resultadosestructura', $itemcomb->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                            @csrf
                                            @if($itemcomb->asignacionEvaluacion)
                                                <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$itemcomb->asignacionEvaluacion['id_asignaeva']}}">
                                            @endif
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                        </form>
                                    @endif
                                    <!--                <button type="submit" id="table-esctructura" class="btn btn-primary">
                    <span class="text ">Guardar</span>
                    </button>-->

                                    <div class="card-footer {{--{{$protocolo->registroCmpleto ? '' : 'bg-gradient-danger'}}--}}">
                                        <div class="justify-content-end row">
                                            <!--Botones-->
                                            @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @php
                                                    $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                @endphp
                                                @if($ultimaEvaluacion->id_resultado == 1  || $ultimaEvaluacion->id_resultado == 2)
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-tarjeta-tecnica-{{$itemcomb->id_protocolo}}" title="Tarjeta Técnica" class="btn btn-light position-relative mx-1">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                    @include("investigacion.protocolos.tarjeta-tecnica")
                                                @endif
                                            @endif


                                            <a href="#" data-toggle = "modal" data-target = "#modal-productos-esperados-{{$itemcomb->id_protocolo}}" title="Productos esperados" class="btn btn-success position-relative mx-1">
                                                <i class="fas fa-bookmark text-light">
                                                    @if($itemcomb->productosEsperados->count() == 0)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.productos-esperados")

                                            <a href="#" data-toggle = "modal" data-target = "#modal-investigadores-{{$itemcomb->id_protocolo}}" title="Investigadores" class="btn btn-warning position-relative mx-1">
                                                <i class="fas fa-users text-light">
                                                    @if($itemcomb->investigadores->count() == 0 )
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.investigadores")


                                            <a href="{{ route('investigacion-g-actividades.protocolo', $itemcomb->id_protocolo) }}" class="btn btn-primary position-relative" >
                                                <i class="material-icons" title="Actividades"><i class="fas fa-clipboard"></i>
                                                    @if($itemcomb->actividadesPorMesesRegistradas == false)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>

                                            <!--Componente documento-->
                                            @include('investigacion.componentes.documentos',
                                                ['modal' => 'documento-protocolo-'.$itemcomb->id_protocolo,
                                                    'propietario_id' => $itemcomb->id_protocolo,
                                                    'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                                    'propietario' => $itemcomb,
                                                    'evaluacion' => true,
                                                    'registro' => true])

                                            <!--End componente documento-->

                                            @if($itemcomb->asignacionEvaluacion == null || ($itemcomb->asignacionEvaluacion->evaluacion && $itemcomb->asignacionEvaluacion->evaluacion->id_resultado = 2))
                                                @if($itemcomb->asignacionEvaluacion)
                                                    @php
                                                        $ultimaEvaluacion = $itemcomb->asignacionEvaluacion->evaluacion()->latest()->first();
                                                    @endphp

                                                    @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                                                        <a href="#" data-toggle = "modal" data-target = "#modal-edit-{{$itemcomb->id_protocolo}}"  title="Editar" class="btn btn-success mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                        @include("investigacion.protocolos.edit")
                                                        <form action="{{route('investigacion-g-protocolo.destroy', $itemcomb->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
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
<!--        En tab protocolosaceptados-->

        <div class="tab-pane container fade" id="tabProtocoloRechazado">
            <br>
            <br>
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif
            <div class="row content-wrapper">
                @foreach ($protocolos as $protocolo)
                    @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                        @php
                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                        @endphp
                        @if($ultimaEvaluacion->id_resultado == 3)
                            <div class="col-md-4 mb-5 ">
                                <div class="card card-user border-bottom-primary" >
                                    <div  class="card-body" title="{{$protocolo->titulo}}">
                                        <div class="text-right">

                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                    <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                    <h5><span class="h2 p-2 text-white badge bg-success">Correcion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6)
                                                    <h5><span class ="h2 p-2 text-white badge bg-success">Registro completo</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 7)
                                                    <h5><span class="h2 p-2 text-white badge bg-secondary">Registro incompleto</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                    <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                                @endif
                                            @else

                                            @endif--}}


                                            {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @endif
                                            @endif--}}

                                        </div>
                                        {{--@if($protocolo->productosEsperados->count()==0)
                                        @endif--}}


                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            {{--@if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary"></span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success"></span></h5>
                                            @endif--}}
                                        @else
                                            @if($protocolo->productosEsperados->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->documento == null)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @elseif($protocolo->investigadores->count() == 0)
                                                <h5><span class="h2 p-2 text-white badge btn-secondary">Registro Incompleto</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>

                                                {{-- @else($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                                            <h5><span class="h2 p-2 text-white badge bg-success">Aceptado con Cambios</span></h5>--}}
                                            @endif

                                        @endif

                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                            @php
                                                $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                            @endphp
                                            @if($ultimaEvaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($ultimaEvaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif

                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                <h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                <h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 3)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 4)
                                                <h5><span class="h2 p-2 text-white badge bg-success">Corrección</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 5)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En correciones</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 8)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">En evaluacion</span></h5>
                                            @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 9)
                                                <h5><span class="h2 p-2 text-white badge" style="background-color: #9c5f38">Reactivado</span></h5>
                                            @else
                                                <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>
                                            @endif
                                        @endif--}}
                                        {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}


                                        <div class="row no-gutters align-items-center mt-2">
                                            <div class="col mr-2">
                                                <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                                                <div class="text-md text-primary mb-1">Clave Registro:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                                                </div>
                                                <div class="text-md text-primary mb-1">Linea:
                                                    <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Inicio:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Fecha Termino:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                                                </div>
                                                <div class="text-md  text-primary mb-1">Resumen:
                                                    <span class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Boton Enviar a evaluacion-->
                                    {{--@if($protocolo->productosEsperados->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan productos" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->actividadesPorMesesRegistradas==false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan actividades" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->documento == null)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Falta documento" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->investigadores->count() == 0)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion == false)
                                        <form action="" class="">
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Faltan investigadores" style="background-color:#6610f2;" disabled><i class="fas">Enviar</i></button>
                                        </form>
                                    @elseif($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                        @php
                                            $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                        @endphp
                                        @if($ultimaEvaluacion->id_resultado!=8 && $ultimaEvaluacion->id_resultado!=3 && $ultimaEvaluacion->id_resultado != 1 )
                                            <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="">
                                                @csrf
                                                @if($protocolo->asignacionEvaluacion)
                                                    <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                                @endif
                                                <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                            </form>
                                        @endif
                                        --}}{{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)

                                            @if( $ultimaEvaluacion->id_resultado == 8 ||  $ultimaEvaluacion->id_resultado == 2)
                                            @else

                        <!--                        <form action="" class="">
                                                    <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                                </form>-->
                                            @endif
                                        @endif--}}{{--
                                    @else
                                        <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                            @csrf
                                            @if($protocolo->asignacionEvaluacion)
                                                <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                            @endif
                                            <button type="submit" class="btn text-white float-right mx-1 m-2" title="Enviar a Evaluacion" style="background-color:#6610f2;"><i class="fas">Enviar</i></button>
                                        </form>
                                    @endif--}}

<!--                                    <form action="{{ route('investigacion-r-estructura.resultadosestructura', $protocolo->id_protocolo) }}" method="POST" class="enviar-a-evaluacion">
                                        @csrf
                                        @if($protocolo->asignacionEvaluacion)
                                            <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                        @endif-->
                                        @if($convocatoria == false)
                                        <a href="/investigacion-g-convocatoria" id="reactivar" class="btn btn-primary">
                                        <span class="text">Reactivar</span></a>

                                        @else
                                        <form action="{{ route('investigacion-g-convocatoria.protocoloReactivado', $protocolo->id_protocolo) }}" method="POST" class="reactivar">
                                        @csrf
                                        @if($protocolo->asignacionEvaluacion)
                                        <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion['id_asignaeva']}}">
                                        @endif
                                        <button type="submit" class="btn text-white float-right mx-1 m-2" title="Reactivar" style="background-color:#6610f2;"><i class="fas">Reactivar</i></button>
                                        </form>
                                        @endif

<!--                                    </form>-->

                                    <!--                <button type="submit" id="table-esctructura" class="btn btn-primary">
                    <span class="text ">Guardar</span>
                    </button>-->

                                    <div class="card-footer {{--{{$protocolo->registroCmpleto ? '' : 'bg-gradient-danger'}}--}}">
                                        <div class="justify-content-end row">
                                            <!--Botones-->
                                            @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @php
                                                    $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                @endphp
                                                @if($ultimaEvaluacion->id_resultado == 1  || $ultimaEvaluacion->id_resultado == 2)
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}" title="Tarjeta Técnica" class="btn btn-light position-relative mx-1">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                    @include("investigacion.protocolos.tarjeta-tecnica")
                                                @endif
                                            @endif


                                            <a href="#" data-toggle = "modal" data-target = "#modal-productos-esperados-{{$protocolo->id_protocolo}}" title="Productos esperados" class="btn btn-success position-relative mx-1">
                                                <i class="fas fa-bookmark text-light">
                                                    @if($protocolo->productosEsperados->count() == 0)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.productos-esperados")

                                            <a href="#" data-toggle = "modal" data-target = "#modal-investigadores-{{$protocolo->id_protocolo}}" title="Investigadores" class="btn btn-warning position-relative mx-1">
                                                <i class="fas fa-users text-light">
                                                    @if($protocolo->investigadores->count() == 0 )
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>
                                            @include("investigacion.protocolos.investigadores")


                                            <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}" class="btn btn-primary position-relative" >
                                                <i class="material-icons" title="Actividades"><i class="fas fa-clipboard"></i>
                                                    @if($protocolo->actividadesPorMesesRegistradas == false)
                                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                    @endif
                                                </i>
                                            </a>

                                            <!--Componente documento-->
                                            @include('investigacion.componentes.documentos',
                                                ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                                    'propietario_id' => $protocolo->id_protocolo,
                                                    'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                                    'propietario' => $protocolo,
                                                    'evaluacion' => true,
                                                    'registro' => true])

                                            <!--End componente documento-->

                                            @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado = 2))
                                                @if($protocolo->asignacionEvaluacion)
                                                    @php
                                                        $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                    @endphp

                                                    @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                                                        <a href="#" data-toggle = "modal" data-target = "#modal-edit-{{$protocolo->id_protocolo}}"  title="Editar" class="btn btn-success mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                        @include("investigacion.protocolos.edit")
                                                        <form action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Eliminar" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        </form>
                                                    @endif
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

@include("investigacion.protocolos.create")

{{--@else
<div class="alert alert-danger">Usted no tiene acceso a esta pagina</div>
@endif--}}
@section('validate')

@if($errors->any() && old("mode")=='producto-esperado-create'))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-productos-esperados-{{old("id_protocolo")}}')).show();
            new bootstrap.Modal(document.getElementById('modal-productos-esperados-create-{{old("id_protocolo")}}')).show();
        </script>
    @endpush
@elseif($errors->any() && (old("id_rol") || old("mode")=='investigador-externo'))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-investigadores-{{old("id_protocolo")}}')).show();
            new bootstrap.Modal(document.getElementById('modal-investigador')).show();
        </script>
    @endpush
@elseif($errors->any() && old("id_protocolo"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-{{old("id_protocolo")}}')).show();
        </script>
    @endpush
@elseif($errors->any() && old("propietario_id"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('documento-convocatoria-{{old("propietario_id")}}')).show();
        </script>
    @endpush
@elseif($errors->any() && old("id_rol"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-investigadores-{{old("id_protocolo")}}')).show();
            new bootstrap.Modal(document.getElementById('modal-investigador')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-protocolo')).show();
        </script>
    @endpush
@endif
@error('documento')
    @push("scripts")
        <script type="text/javascript">
            toastr["error"]("{{$message}}", "Atencion")
        </script>

    @endpush
@enderror
@endsection
@endsection

@push('scripts')
<script type="text/javascript">
    $('.eliminar-protocolo').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de eliminar este registro?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });

    $('.editar').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: 'Si modificas la vigencia del proyecto corres el ' +
                'riesgo de que se borren los productos y actividades asignadas',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Entendido'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });

    $('.eliminar-documento').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de eliminar este documento?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });

    $('.eliminar-investigador').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de eliminar este documento?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });

    $('.eliminar-investigador-externo').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de eliminar este documento?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });

    $('.enviar-a-evaluacion').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de enviar su protocolo a evaluacion?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Enviar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
    $('.reactivar').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de Reenviar su protocolo?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Reactivar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });

    document.getElementById('Enviar a Evaluacion').addEventListener('click',function (){
        var palomita=document.createElement('div');
        palomita.id='palomita';

        setTimeout(function () {
                palomita.remove();
            },1000);
        document.body.appendChild(palomita);
    });

    $(function(){

        const $modal_protocolo = $('#modal-protocolo');
        const $botonmodal_protocolo = $('#botonmodal_protocolo');

        $botonmodal_protocolo.on('click',function (){
            $modal_protocolo.modal('show');
        });

        $modal_protocolo.on('hidden.bs.modal', function (event) {
            const $formulario = $modal_protocolo.find('form');
            //console.log($formulario);
            $formulario[0].reset();
        });

    });



</script>
@endpush
