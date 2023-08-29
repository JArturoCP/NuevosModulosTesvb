
@extends('layouts.template')

@section('template_title')
    Asignación de Protocolos
@endsection

@section('css')

    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >

    <meta charset="utf-8">
@endsection

@section('content')
    <!-- Nav pills -->

    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="pill" href="#tabAsignado">Asignados</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabSinasignar">Sin Asignar</a>
        </li>
    </ul>

    <!-- Tab panes -->

    <div class="tab-content">
        <div class="tab-pane container active" id="tabAsignado">
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif

            <div class="row pt-5">
                @foreach($protocolos as $protocolo)

                        {{---}}@if($protocolo->asignacionEvaluacion == true)--}}

                        <div class="col-4 " >
                            <div class="card " >
                                <div class="card-header">
                                    <h5 class="text-primary">{{$protocolo->titulo}}</h5>
                                </div>
                                <div class="card-body">

                                    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
                                    <b>Línea</b><p>{{$protocolo->linea->descripcion_l}}</p>
                                    <b>Fecha inicio</b><p>{{ucwords($protocolo->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                    <b>Fecha termino</b><p>{{ucwords($protocolo->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                    <b>Investigador responsable</b><p>{{$protocolo->investigadorResponsable->user->name ?? 'Sin datos registrados'}}</p>
                                    <b>Encargado de la Revisión</b><p>{{$protocolo->getEvaluador()->getInvestigador->investigador->user->gnralPersonal->nombre ?? 'Sin registros'}}</p>

                                        <div>
                                            <a href="#" data-toggle = "modal" data-target = "#exampleModalCenter-{{$protocolo->id_protocolo}}" title="Info Evaluador" class="btn btn-secondary position-relative mx-1">
                                                <i class="fas fa-user-cog"></i>
                                            </a>
                                        </div>

                                </div>
                            </div>
                        </div>
                      {{--- @endif--}}

                        @endforeach

            </div>
        </div>

        <div class="tab-pane container fade" id="tabSinasignar">
            @if (count($SinAsignar)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No Hay Protocolos Por Mostrar
                    </div>
                </div>
            @endif
            <div class="row pt-5">

                @foreach($SinAsignar as $protocoloe)
                    <div class="col-4" >
                        {{--@if($protocolo->asignacionEvaluacion == null)--}}
                        <div class="card " >
                            <div class="card-header">
                                <h5 class="text-primary">{{$protocoloe->titulo}}</h5>
                                <div class="text-right">
                                        <h5><span class="h2 p-2 text-white badge bg-secondary">Sin Asignar</span></h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <b>Línea</b><p>{{$protocoloe->linea->descripcion_l}}</p>
                                <b>Fecha Inicio</b><p>{{ucwords($protocoloe->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                <b>Fecha Termino</b><p>{{ucwords($protocoloe->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                <b>Investigador Responsable</b><p>{{$protocoloe->investigadorResponsable->user->name ?? 'Sin Datos Registrados'}}</p>



                                <form action="{{route('investigacion-jd-asignacionprot.store')}}" method="POST">
                                    @csrf
                                    <input type="hidden" class="id_investigador" name="id_investigador">

<<<<<<< HEAD
                                    <input type="hidden" name="id_protocolo" value="{{$protocoloe->id_protocolo}}">
                                    <b>Encargado de la Revisión</b>

                                    <select class="form-control" name="id_investigador" id="id_investigador" data-style="btn-primary">
                                        <option selected  disabled> Seleccione un Encargado </option>
                                        @foreach($investigadores as $investigador)
                                            <option value="{{$investigador->id_comite}}"> {{$investigador->nombre ??'Sin Datos'}} </option>
                                        @endforeach
                                    </select>
                                        <!--                                                        <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>-->
                                        @error('id_investigador')<div class="text-danger">{{$message}}</div>@enderror
=======
                                        @if($protocoloe->investigadores->count() == 0 )
                                            <h5><span class="h2 p-2 text-white badge bg-danger">No Existen Investigadores</span></h5>git
                                        @else
                                            @if($protocoloe->documento == null)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Falta Documento Del Protocolo</span></h5>
                                            @else
                                                <form action="{{route('investigacion-jd-asignacionprot.store')}}" method="POST">
                                            @csrf
                                            <input type="hidden" class="id_investigador" name="id_investigador">

                                            <input type="hidden" name="id_protocolo" value="{{$protocoloe->id_protocolo}}">
                                            <select class="form-control" name="id_investigador" id="id_investigador" data-style="btn-primary">
                                                <option selected  disabled> Seleccione un Encargado </option>
                                                @foreach($investigadores as $investigador)
                                                    <option value="{{$investigador->id_usuario}}"> {{$investigador->id_usuario ??'Sin Datos'}} </option>
                                                @endforeach
                                            </select>
                                                    {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}
                                                    @if($protocoloe->productosEsperados->count() == 0&&$protocolo->investigadores->count() == 0&&$protocolo->documento == null)
                                                        <h5><span class="h2 p-2 text-white badge bg-danger">No se ha completado el registro</span></h5>
                                                    @elseif($protocoloe->actividadesPorMesesRegistradas==false)
                                                        <h5><span class="h2 p-2 text-white badge bg-danger">No se ha completado el registro</span></h5>
                                                    @else
<!--                                                        <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>-->

                                                        <input   name="id_investigador2" class="form-control inputIdInvestigador"  placeholder="Buscar" type="text"></input>
>>>>>>> 4bfdff57290851570e32ef91d99e410014618ad6

                                        <button type="submit" class="btn btn-primary mt-3 mr-2 float-right">
                                            <span class="text ">Asignar</span>
                                        </button>
                                </form>
                            </div>
                        </div>
                        {{--@endif--}}
                    </div>
                @endforeach

            </div>
        </div>
    </div>
    @foreach($protocolos as $protocolo)
        <div class="modal fade" id="exampleModalCenter-{{$protocolo->id_protocolo}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Ficha Técnica</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                        <p class="text-primary">{{date("d-m-Y",strtotime($protocolo->f_inicio))}} al {{date("d-m-Y",strtotime($protocolo->f_fin))}}</p>
                        <table class="table table-striped mb-0">
                            <tbody>
                            <tr>
                                <td>
                                   Evaluador
                                </td>
                                <td>
                                {{$protocolo->getEvaluador()->getInvestigador->investigador->user->gnralPersonal->nombre}}
                                </td>
                                {{--
                                    @if ($protocolo->asignacionEvaluacion == true)
                                        @if($protocolo->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                            <td>{{$investigador->investigador->user->name??"Sin existencia"}}</td>
                                            <td>Investigador Encargado de la Revisión</td>
                                            @break
                                        @endif
                                    @endif
                                    ---}}
                            </tr>
                            </tbody>
                        </table>
                        <table class="table table-striped mb-0">
                            <tbody>

                            <tr>Protocolos Asignados
                                <td>Numero de Protocolos</td>
                                <td>{{$protocolo->getEvaluador()->countProtocolos()}}</td>
                            </tr>

                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

@endsection

@push("scripts")
    <script type="text/javascript">
        var datasrcInvestigador = [
            @foreach($investigadores as $investigador)
                {label: '{{$investigador->investigador->user->name ?? 'Sin registros'}} - {{$investigador->investigador->user->informacionPersonal->horarioActual() ?$investigador->investigador->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre : 'Sin registros'}}', value: {{$investigador->id_investigador}}},
            @endforeach
        ];

        console.log(datasrcInvestigador);
        $('.inputIdInvestigador').each(function(index, element ){
            console.log(index);
            let input_Investigador = new Array($('.inputIdInvestigador').length);
             input_Investigador[index] = new Autocomplete(element, {
                onSelectItem: ({label, value}) => {
                    $('.id_investigador').val(value);
                    //console.log("user selected:", label, value);
                },
                data: datasrcInvestigador,
                showValue: true,
            });
        });
    </script>
@endpush
