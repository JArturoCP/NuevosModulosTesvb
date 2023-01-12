@extends('layouts.template')

@section('template_title')
    Asignación de Protocolos
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')
    <div>
        <nav>
            <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Asignados</a>
                <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Sin asignar</a>
            </div>
        </nav>
    </div>


    <div class="card-body" id="nav-tabContent">
        <div class="row tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay protocolos por mostrar
                    </div>
                </div>
            @endif
                    @foreach($protocolos as $protocolo)
                        <div class="col-4 " >
                            @if($protocolo->asignacionEvaluacion == true)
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
                                    <b>Línea</b><p>{{$protocolo->linea->descripcion_l}}</p>
                                    <b>Fecha inicio</b><p>{{ucwords($protocolo->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                    <b>Fecha termino</b><p>{{ucwords($protocolo->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                    <b>Investigador responsable</b><p>{{$protocolo->investigadorResponsable->user->name ?? 'Sin datos registrados'}}</p>

                                    @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2 ))
                                        <form action="{{route('investigacion-jd-asignacionprot.store')}}" method="POST">
                                            @csrf
                                            <input type="hidden" class="id_investigador" name="id_investigador">

                                            <input type="hidden" name="id_protocolo" value="{{$protocolo->id_protocolo}}">
                                            {{-- <select class="form-control" name="id_investigador" id="id_investigador" data-style="btn-primary">
                                                 <option selected  disabled> Seleccione una opción </option>
                                                 @foreach($investigadores as $investigador)
                                                     <option value="{{$investigador->id_investigador}}"> {{$investigador->user->informacionPersonal->nombre ??'Sin datos'}} </option>
                                                 @endforeach
                                             </select>--}}
                                            <input  id="inputIdInvestigador"  name="id_investigador2" class="form-control" placeholder="Buscar" type="text"></input>

                                            @error('id_investigador')<div class="text-danger">{{$message}}</div>@enderror

                                            <button type="submit" class="btn btn-primary mt-3 mr-2 float-right">
                                                <span class="text ">Asignar</span>
                                            </button>

                                        </form>
                                    @else
                                        @foreach ($investigadores as $investigador)
                                            @if ($protocolo->asignacionEvaluacion == true)
                                                @if($protocolo->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                                    <b>Encargado de la revisión</b><p>{{$investigador->investigador->user->name ?? 'Sin registros'}}</p>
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
                            @endif
                        </div>
                    @endforeach
        </div>
        <div class="row tab-pane fade " id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
            @if (count($protocolos)==null)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay protocolos por mostrar
                    </div>
                </div>
            @endif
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
                            <b>Fecha inicio</b><p>{{ucwords($protocoloe->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                            <b>Fecha termino</b><p>{{ucwords($protocoloe->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                            <b>Investigador responsable</b><p>{{$protocoloe->investigadorResponsable->user->name ?? 'Sin datos registrados'}}</p>



                        @if($protocoloe->asignacionEvaluacion == null || ($protocoloe->asignacionEvaluacion->evaluacion && $protocoloe->asignacionEvaluacion->evaluacion->id_resultado == 2 ))
                                <form action="{{route('investigacion-jd-asignacionprot.store')}}" method="POST">
                                    @csrf
                                    <input type="hidden" class="id_investigador" name="id_investigador">

                                    <input type="hidden" name="id_protocolo" value="{{$protocoloe->id_protocolo}}">
                                    {{-- <select class="form-control" name="id_investigador" id="id_investigador" data-style="btn-primary">
                                         <option selected  disabled> Seleccione una opción </option>
                                         @foreach($investigadores as $investigador)
                                             <option value="{{$investigador->id_investigador}}"> {{$investigador->user->informacionPersonal->nombre ??'Sin datos'}} </option>
                                         @endforeach
                                     </select>--}}
                                    <input   name="id_investigador2" class="form-control inputIdInvestigador"  placeholder="Buscar" type="text"></input>

                                    @error('id_investigador')<div class="text-danger">{{$message}}</div>@enderror

                                    <button type="submit" class="btn btn-primary mt-3 mr-2 float-right">
                                        <span class="text ">Asignar</span>
                                    </button>

                                </form>
                            @else
                                @foreach ($investigadores as $investigador)
                                    @if ($protocoloe->asignacionEvaluacion == true)
                                        @if($protocoloe->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                            <b>Encargado</b><p>{{$investigador->user->informacionPersonal->nombre }}</p>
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

    @foreach($protocolos as $protocolo)
    <div class="modal fade" id="exampleModalCenter-{{$protocolo->id_protocolo}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Ficha técnica</h5>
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
                                            <td>{{$investigador->user->informacionPersonal->nombre }}</td>
                                            <td>Investigador encargado de la revisión</td>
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
                            <td>{{count($investigador->asignacionEvaluacion) ?? 'Sin datos registrados'}}</td>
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
            {label: '{{$investigador->investigador->user->name ?? 'Sin registros'}} - {{$investigador->investigador ? $investigador->investigador->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre : 'Sin registros'}}', value: {{$investigador->id_investigador}}},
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
