@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

    {{--<div class="row content-wrapper p-5">--}}
        <form method="POST" action="{{ route('investigacion-jd-informe.store') }}" enctype="multipart/form-data">
        @csrf

            <input type="hidden" name="id_protocolo" value="{{$protocolos_all->id_protocolo}}">
            <input type="hidden" name="id_tipo_inf" value="{{$protocolos_all->f_fin<now()?"2":"1"}}">
            <input type="hidden" name="id_periodo_envio_inf" value="{{$inv_periodo_envio_inf->id_periodo_envio_inf??0}}">

            <div class="col">
            <div class="row">
                <div class="col text-center">
                    <span class="text">
                        Antes de proporcionar la información solicitada, lea cuidadosamente cada uno de los rubros que contiene el presente formato.
                    </span>
                </div>
            </div>
            <div class="card text border-bottom-info">
                <div class="card-header">
                    <h4 class="card-title">{{$protocolos_all->titulo}}</h4>
                </div>
                <div class="card-body">
                    <h5 class="card-title">Clave: <b>{{$protocolos_all->clave_registro}}</b></h5>
                    <h5 class="card-title">Tipo de informe: <b>{{$protocolos_all->f_fin<now()?"Final":"Trimestral"}}</b></h5>
                    <h5 class="card-title">Periodo: <b>Del {{$inicio->format('d-m-Y')}} Hasta {{$fin->format('d-m-Y')}}</b></h5>
                </div>
            </div>
            <div class="card mt-5">
                <h4 class="ml-5">Metas</h4>
                <div class="table-responsive">
                    @if($metas_all->isEmpty())
                        <div class="alert alert-info">
                            <span> No hay productos esperados en este periodo </span>
                        </div>
                    @else

                    <!--Validaciones-->
                    @if($errors->has('metas_obtenidas')||$errors->has('metas_obtenidas.*')||$errors->has('observacion_metas')||$errors->has('observacion_metas.*')||$errors->has('doc_metas')||$errors->has('doc_metas.*'))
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
                    @endif

                    <table id="tabla-metas" class="table table-striped hover" style="width: 100%"> <!-- 1800px -->
                        <thead>
                        <tr>
                            <th class="text-center align-middle" style="max-width: 4%; min-width: 4%;">#</th>
                            <th class="text-center align-middle" style="max-width: 40%; min-width: 40%;">Metas</th>
                            <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad programada</th>
                            <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad lograda</th>
                            <th class="text-center align-middle" style="max-width: 34%; min-width: 34%;">Observación</th>
                            <th class="text-center align-middle" style="max-width: 12%; min-width: 12%;">Documento de comprobación</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach($metas_all as $meta)
                                <tr>
                                    <input type="hidden" name="id_meta[]" value="{{$meta->id_protprod}}">
                                    <td class="text-center">{{$loop->iteration}}</td>
                                    <td class="text-center">{{$meta->descripcion_pe}}</td>  <!-- No hay metas programadas-->
                                    <td class="text-center">1</td>
                                    <td class="text-center">
                                        <input type="number" class="form-control text-center" name="metas_obtenidas[{{$meta->id_protprod}}]" id="metas_obtenidas" value="{{old('metas_obtenidas.'.$meta->id_protprod)}}">
                                    </td>
                                    <td class="text-center">
                                        <textarea class="form-control" name="observacion_metas[{{$meta->id_protprod}}]" id="observacion_metas" rows="3"> {{old("observacion_metas.".$meta->id_protprod)}} </textarea>
                                    </td>
                                    <td class="text-center">
                                        <input class="form-control form-control-sm" name="doc_metas[{{$meta->id_protprod}}]" id="doc_metas" type="file" value="{{old('doc_metas.'.$meta->id_protprod)}}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>

            <div class="card mt-5">
                <h4 class="ml-5">Actividades</h4>
                <div class="table-responsive">

                    @if($errors->has('act_obtenidas')||$errors->has('act_obtenidas.*')||$errors->has('observacion_act')||$errors->has('observacion_act.*')||$errors->has('doc_act')||$errors->has('doc_act.*'))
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
                    @endif

                    <table id="tabla-actividades" class="table table-striped hover" style="width: 100%">
                        <thead>
                        <tr>
                            <th class="text-center align-middle" style="max-width: 4%; min-width: 4%;">#</th>
                            <th class="text-center align-middle" style="max-width: 40%; min-width: 40%;">Actividades programadas</th>
                            <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad programada</th>
                            <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Cantidad lograda</th>
                            <th class="text-center align-middle" style="max-width: 15%; min-width: 15%;">Comprobatorio</th>
                            <th class="text-center align-middle" style="max-width: 19%; min-width: 19%;">Observación</th>
                            <th class="text-center align-middle" style="max-width: 12%; min-width: 12%;">Documento de comprobación</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($actividades_all as $actividad)
                                <tr>
                                    <input type="hidden" name="id_actividad[]" value="{{$actividad->id_actividad}}">
                                    <td class="text-center">{{$loop->iteration}}</td>
                                    <td class="text-center">{{$actividad->descripcion}}</td>
                                    <td class="text-center">1</td>
                                    <td><input type="number" class="form-control text-center" name="act_obtenidas[{{$actividad->id_actividad}}]" id="act_obtenidas" value="{{old('act_obtenidas.'.$actividad->id_actividad)}}">
                                    </td>
                                    <td class="text-center">{{$actividad->etiqueta}}</td>
                                    <td class="text-center">
                                        <textarea class="form-control" name="observacion_act[{{$actividad->id_actividad}}]" id="observacion_act" rows="3"> {{old("observacion_act.".$actividad->id_actividad)}} </textarea>
                                    </td>
                                    <td class="text-center">
                                        <input type="file" class="form-control form-control-sm" name="doc_act[{{$actividad->id_actividad}}]" id="doc_act" value="{{old('doc_act.'.$actividad->id_actividad)}}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card mt-5">
                <h4 class="ml-5">Observaciones</h4>
                @if($errors->has('observacion_gnral'))
                    <div class="alert alert-danger">
                        @error('observacion_gnral')
                        <ul>
                            <li>Es necesario colocar una observacion general del informe</li>
                        </ul>
                        @enderror
                    </div>
                @endif
                <textarea class="form-control" rows="4" cols="12" name="observacion_gnral" id="observacion_gnral">{{old('observacion_gnral')}}</textarea>
            </div>
            <div class="row mt-5">
                <div class="d-grid gap-2 mx-auto">
                    <a href="{{ url("investigacion-g-protocolo") }}" class="btn btn-danger btn-lg" type="button">Cancelar</a>
                </div>
                <div class="d-grid gap-2 mx-auto">
                    <button class="btn btn-primary btn-lg" type="submit">Enviar</button>
                </div>
            </div>
        </div>
        </form>
    {{--</div>--}}
@endsection
