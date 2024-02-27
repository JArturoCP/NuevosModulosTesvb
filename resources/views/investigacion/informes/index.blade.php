@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')
    <div class="col">
        <div class="card text border-bottom-info">
            <div class="card-header">
                <h4 class="card-title">{{$informes_all->titulo}}</h4>
            </div>
            <div class="card-body">
                <h5 class="card-title">Clave: <b>{{$informes_all->clave_registro}}</b></h5>
                <h5 class="card-title">Tipo de informe: <b>{{$informes_all->f_fin<now()?"Final":"Trimestral"}}</b></h5>
                <h5 class="card-title">Periodo del informe: <b>Del {{$inicio->format('d-m-Y')}} Hasta {{$fin->format('d-m-Y')}}</b></h5>
                <h5 class="card-title">Fecha y hora de elaboración de informe: <b>{{$informes_all->fecha_elaboracion}}</b></h5>
            </div>
        </div>

        <div class="card mt-5">
            <h4 class="ml-5">Metas</h4>
            <div class="table-responsive">
                @if($seguimiento_meta->isEmpty())
                    <div class="alert alert-info">
                        <span> No hay productos esperados en este periodo </span>
                    </div>
                @else

                    <!--Validaciones-->
                    {{--@if($errors->has('metas_obtenidas')||$errors->has('metas_obtenidas.*')||$errors->has('observacion_metas')||$errors->has('observacion_metas.*')||$errors->has('doc_metas')||$errors->has('doc_metas.*'))
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->get('metas_obtenidas') as $error)
                                    <li>El arreglo no se envía completo</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('metas_obtenidas.*') as $error)
                                    <li>Es necesario colocar la cantidad lograda</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('observacion_metas') as $error)
                                    <li>El arreglo no se envia completo</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('observacion_metas.*') as $error)
                                    <li>Es necesario colocar la observacion de metas</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('doc_metas') as $error)
                                    <li>Asegurate de subir los archivos necesarios</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('doc_metas.*') as $error)
                                    <li>Asegurate de subir los archivos en formato pdf</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif--}}

                    <table id="tabla-metas" class="table table-striped hover" style="width: 100%"> <!-- 1800px -->
                        <thead>
                            <tr>
                                <th class="text-center align-middle" style="max-width: 4%; min-width: 4%;">#</th>
                                <th class="text-center align-middle" style="max-width: 40%; min-width: 40%;">Metas</th>
                                <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad programada</th>
                                <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad lograda</th>
                                <th class="text-center align-middle" style="max-width: 15%; min-width: 15%;">Observación</th>
                                <th class="text-center align-middle" style="max-width: 12%; min-width: 12%;">Documento de comprobación</th>
                            </tr>
                        </thead>
                        <tbody>

                        @foreach($seguimiento_meta as $seg_meta)
                            <tr>
                                {{--<input type="hidden" name="id_meta[]" value="{{$seg_meta->id_protprod}}">--}}
                                <td class="text-center">{{$loop->iteration}}</td>
                                <td class="text-center">{{$seg_meta->descripcion_pe}}</td>  <!-- No hay metas programadas-->
                                <td class="text-center">1</td>
                                <td class="text-center">{{$seg_meta->cantidad_lograda}}</td>

                                <td class="text-center">
                                    {{--<textarea class="form-control" name="observacion_act[{{$actividad->id_actividad}}]" id="observacion_act" rows="3"> {{old("observacion_act.".$actividad->id_actividad)}} </textarea>--}}
                                    <a href="#" data-toggle="modal" data-target="#modal-observacion_metas{{$loop->index}}"
                                       title="Ver observación" class="btn btn-success mx-1"><i class="material-icons"><i
                                                class="fas fa-edit"></i></i></a>
                                </td>

                                <td class="text-center">
                                    <a target="_blank" href="{{ asset($seg_meta->documento) }}">Ver PDF</a>
                                    {{ $seg_meta->documento }}
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <h4 class="ml-5 mt-4">Actividades</h4>
            <div class="table-responsive">

                {{--@if($errors->has('act_obtenidas')||$errors->has('act_obtenidas.*')||$errors->has('observacion_act')||$errors->has('observacion_act.*')||$errors->has('doc_act')||$errors->has('doc_act.*'))
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->get('act_obtenidas') as $error)
                                <li>El arreglo no se envía completo</li>
                            @endforeach
                        </ul>
                        <ul>
                            @foreach ($errors->get('act_obtenidas.*') as $error)
                                <li>Es necesario colocar la cantidad lograda</li>
                            @endforeach
                        </ul>
                        <ul>
                            @foreach ($errors->get('observacion_act') as $error)
                                <li>El arreglo no se envia completo</li>
                            @endforeach
                        </ul>
                        <ul>
                            @foreach ($errors->get('observacion_act.*') as $error)
                                <li>Es necesario colocar la observacion de actividades</li>
                            @endforeach
                        </ul>
                        <ul>
                            @foreach ($errors->get('doc_act') as $error)
                                <li>Asegurate de subir los archivos necesarios</li>
                            @endforeach
                        </ul>
                        <ul>
                            @foreach ($errors->get('doc_act.*') as $error)
                                <li>Asegurate de subir los archivos en formato pdf</li>
                            @endforeach
                        </ul>
                    </div>
                @endif--}}

                <table id="tabla-actividades" class="table table-striped hover" style="width: 100%">
                    <thead>
                    <tr>
                        <th class="text-center align-middle" style="max-width: 4%; min-width: 4%;">#</th>
                        <th class="text-center align-middle" style="max-width: 35%; min-width: 35%;">Actividades programadas</th>
                        <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad programada</th>
                        <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad lograda</th>
                        <th class="text-center align-middle" style="max-width: 15%; min-width: 15%;">Comprobatorio</th>
                        <th class="text-center align-middle" style="max-width: 20%; min-width: 20%;">Observación</th>
                        <th class="text-center align-middle" style="max-width: 12%; min-width: 12%;">Documento de comprobación</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($seguimiento_act as $seg_actividad)
                        <tr>
                            {{--<input type="hidden" name="id_actividad[]" value="{{$actividad->id_actividad}}">--}}
                            <td class="text-center">{{$loop->iteration}}</td>
                            <td class="text-center">{{$seg_actividad->descripcion}}</td>
                            <td class="text-center">1</td>
                            <td class="text-center">{{$seg_actividad->cantidad_lograda}}</td>
                            <td class="text-center">{{$seg_actividad->etiqueta}}</td>

                            <td class="text-center">
                                {{--<textarea class="form-control" name="observacion_act[{{$actividad->id_actividad}}]" id="observacion_act" rows="3"> {{old("observacion_act.".$actividad->id_actividad)}} </textarea>--}}
                                <a href="#" data-toggle="modal" data-target="#modal-observacion_act{{$loop->index}}"
                                   title="Ver observación" class="btn btn-success mx-1"><i class="material-icons"><i
                                            class="fas fa-edit"></i></i></a>
                            </td>

                            <td class="text-center">
                                Ver documento
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <h4 class="ml-5 mt-4">Observaciones</h4>
            <table id="tabla-observaciones" class="table table-striped hover" style="width: 100%">
                <tbody>
                <tr>
                    <th class="text-justify align-middle" style="max-width: 4%; min-width: 4%;">{{$informes_all->observaciones}}</th>
                </tr>
                </tbody>
            </table>
        </div>

        {{--Modal metas--}}
        @foreach($seguimiento_meta as $index => $seg_meta)
            <div class="modal fade" id="modal-observacion_metas{{$loop->index}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row col-4">
                                <h5 class="modal-title" id="exampleModalLongTitle">Ver observación</h5>
                                <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                        <div class="modal-body">
                            {{$seg_meta->justificacion}}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{--Modal actividades--}}
        @foreach($seguimiento_act as $index => $seg_actividad)
            <div class="modal fade" id="modal-observacion_act{{$loop->index}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row col-4">
                                <h5 class="modal-title" id="exampleModalLongTitle">Añadir observación</h5>
                                <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                        <div class="modal-body">
                            {{$seg_actividad->justificacion}}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach


    </div>
@endsection
