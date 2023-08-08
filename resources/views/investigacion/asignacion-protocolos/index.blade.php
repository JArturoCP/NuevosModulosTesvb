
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
    @role('admin')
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

                        @if($protocolo->asignacionEvaluacion == true)
                        
                        <div class="col-4 " >
                            <div class="card " >
                                <div class="card-header">
                                    <h5 class="text-primary">{{$protocolo->titulo}}</h5>
                                    <div class="text-right">
                                        @if($protocolo->asignacionEvaluacion == true)
                                            <h5><span class="h2 p-2 text-white badge bg-success">Asignado</span></h5>
                                        @else
                                            <h5><span class="h2 p-2 text-white badge bg-secondary">Sin Asignar</span></h5>
                                        @endif

                                    </div>
                                </div>
                                <div class="card-body">
                                    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
                                    <b>Línea</b><p>{{$protocolo->linea->descripcion_l}}</p>
                                    <b>Fecha inicio</b><p>{{ucwords($protocolo->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                    <b>Fecha termino</b><p>{{ucwords($protocolo->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                    <b>Investigador responsable</b><p>{{$protocolo->investigadorResponsable->user->name ?? 'Sin datos registrados'}}</p>
                                    @if($protocolo->asginaEvaluacion)+++++
                                  {{--  @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado ==1 ))--}}
                                        <form action="{{route('investigacion-jd-asignacionprot.store')}}" method="POST">
                                            @csrf
                                            <input type="hidden" class="id_investigador" name="id_investigador">

                                            <input type="hidden" name="id_protocolo" value="{{$protocolo->id_protocolo}}">
                                            {{-- <select class="form-control" name="id_investigador" id="inputIdInvestigador" data-style="btn-primary">
                                                 <option selected  disabled> Seleccione Una Opción </option>
                                                 @foreach($investigadores as $investigador)
                                                     <option value="{{$investigador->id_investigador}}"> {{$investigador->user->informacionPersonal->nombre ??'Sin datos'}} </option>
                                                 @endforeach
                                             </select>--}}

                                             <input  id="id_investigador"  name="id_investigador" class="form-control" placeholder="Buscar" type="text"></input>

                                            @error('id_investigador')<div class="text-danger">{{$message}}</div>@enderror

                                            <button type="submit" class="btn btn-primary mt-3 mr-2 float-right">
                                                <span class="text ">Asignar</span>
                                            </button>

                                        </form>
                                    @else
                                        @foreach ($investigadores as $investigador)
                                            @if ($protocolo->asignacionEvaluacion == true)
                                                @if($protocolo->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                                    <b>Encargado de la Revisión</b><p>{{$investigador->investigador->user->name ?? 'Sin registros'}}</p>
                                                @endif
                                            @endif
                                        @endforeach
                                        <div>
                                            <a href="#" data-toggle = "modal" data-target = "#exampleModalCenter-{{$protocolo->id_protocolo}}" title="Info Evaluador" class="btn btn-secondary position-relative mx-1">
                                                <i class="fas fa-user-cog"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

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
                                    @if($protocoloe->asignacionEvaluacion == true)
                                        <h5><span class="h2 p-2 text-white badge bg-success">Asignado</span></h5>
                                    @else
                                        <h5><span class="h2 p-2 text-white badge bg-secondary">Sin Asignar</span></h5>

                                    @endif

                                </div>
                            </div>
                            <div class="card-body">
                                <b>Línea</b><p>{{$protocoloe->linea->descripcion_l}}</p>
                                <b>Fecha Inicio</b><p>{{ucwords($protocoloe->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                <b>Fecha Termino</b><p>{{ucwords($protocoloe->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                <b>Investigador Responsable</b><p>{{$protocoloe->investigadorResponsable->user->name ?? 'Sin Datos Registrados'}}</p>



                                @if($protocoloe->asignacionEvaluacion == null || ($protocoloe->asignacionEvaluacion->evaluacion && $protocoloe->asignacionEvaluacion->evaluacion->id_resultado == 2 ))
                                    @if($protocoloe->productosEsperados->count() == 0)
                                        <h5><span class="h2 p-2 text-white badge bg-danger">Faltan Productos Esperados</span></h5>
                                    @else

                                        @if($protocoloe->investigadores->count() == 0 )
                                            <h5><span class="h2 p-2 text-white badge bg-danger">No Existen Investigadores</span></h5>
                                        @else
                                            @if($protocoloe->documento == null)
                                                <h5><span class="h2 p-2 text-white badge bg-danger">Falta Documento Del Protocolo</span></h5>
                                            @else
                                                <form action="{{route('investigacion-jd-asignacionprot.store')}}" method="POST">
                                            @csrf
                                            <input type="hidden" class="id_investigador" name="id_investigador">

                                            <input type="hidden" name="id_protocolo" value="{{$protocoloe->id_protocolo}}">
                                            {{--<select class="form-control" name="id_investigador" id="id_investigador" data-style="btn-primary">
                                                <option selected  disabled> Seleccione un Encargado </option>
                                                @foreach($investigadores as $investigador)
                                                    <option value="{{$investigador->id_usuario}}"> {{$investigador->id_usuario ??'Sin Datos'}} </option>
                                                @endforeach
                                            </select>--}}
                                                    {{--@dd($protocolo->actividadesPorMesesRegistradas)--}}
                                                    @if($protocoloe->productosEsperados->count() == 0&&$protocolo->investigadores->count() == 0&&$protocolo->documento == null)
                                                        <h5><span class="h2 p-2 text-white badge bg-danger">No se ha completado el registro</span></h5>
                                                    @elseif($protocoloe->actividadesPorMesesRegistradas==false)
                                                        <h5><span class="h2 p-2 text-white badge bg-danger">No se ha completado el registro</span></h5>
                                                    @else
<!--                                                        <h5><span class="h2 p-2 text-white badge bg-success">Registro Completo</span></h5>-->
                                                        <b>Encargado de la Revisión</b>
                                                        <input   name="id_investigador2" class="form-control inputIdInvestigador"  placeholder="Buscar" type="text"></input>

                                                        @error('id_investigador')<div class="text-danger">{{$message}}</div>@enderror

                                                        <button type="submit" class="btn btn-primary mt-3 mr-2 float-right">
                                                            <span class="text ">Asignar</span>
                                                        </button>
                                                    @endif


                                        </form>
                                            @endif
                                        @endif
                                    @endif
                                @else
                                    @foreach ($investigadores as $investigador)
                                        {{--dd($investigador)--}}
                                        @if ($protocoloe->asignacionEvaluacion == true)
                                            {{--dd($protocoloe->asignacionEvaluacion->id_investigador==$investigador->id_investigador)--}}
                                            @if($protocoloe->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                                {{--dd($investigador->user->informacionPersonal)--}}
                                                {{--$investigador->user->informacionPersonal->nombre--}}
                                                <b>Encargado de la Revisión</b><p>{{ $investigador->investigador->user->name}}</p>
                                            @endif
                                        @endif
                                    @endforeach
                                    <div>
                                        <a href="#" data-toggle = "modal" data-target = "#exampleModalCenter-{{$protocoloe->id_protocolo}}" title="Info Evaluador" class="btn btn-secondary position-relative mx-1">
                                            <i class="fas fa-user-cog"></i>
                                        </a>
                                    </div>
                                @endif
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
                            <tr>Evaluador
                                @foreach($investigadores as $investigador)
                                    @if ($protocolo->asignacionEvaluacion == true)
                                        @if($protocolo->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                            <td>{{$investigador->investigador->user->name}}</td>
                                            <td>Investigador Encargado de la Revisión</td>
                                            @break
                                        @endif
                                    @endif
                                @endforeach
                            </tr>

                            </tbody>
                        </table>
                        <table class="table table-striped mb-0">
                            <tbody>

                            <tr>Protocolos Asignados
                                <td>Numero de Protocolos</td>
                                <td>{{count($investigador->asignacionEvaluacion) ?? 'Sin Datos Registrados'}}</td>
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
    @else
<div class="alert alert-danger">Usted no tiene acceso a esta pagina</div>
@endrole
@endsection



@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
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
