@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

<div class="row content-wrapper p-5">
    <div class="col">
        <div class="row">
            <div class="col text-center">
                <span class="text">
                    Antes de proporcionar la información solicitada, lea cuidadosamente cada uno de los rubros que contiene el presente formato.
                </span>
            </div>
        </div>
        <div class="card text col-12 border-bottom-info">
            <div class="card-header">
                <h4 class="card-title">{{$protocolos_all->titulo}}</h4>
            </div>
            <div class="card-body">
                <h5 class="card-title">Clave: <b>{{$protocolos_all->clave_registro}}</b></h5>
                <h5 class="card-title">Tipo de informe: <b>{{$protocolos_all->f_fin<now()?"Final":"Trimestral"}}</b></h5>
                <h5 class="card-title">Periodo: <b>De 01/03/2022 Hasta 01/04/2024 Falta calcularla</b></h5>
            </div>
        </div>
        <div class="card mt-5">
            <h4 class="ml-5">Metas</h4>
                <div class="table-responsive">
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
                                <td class="text-center">{{$loop->iteration}}</td>
                                <td class="text-center">{{$meta->descripcion_pe}}</td>
                                <td class="text-center">1</td>
                                <td class="text-center"><input type="number" class="form-control text-center"></td>
                                <td class="text-center"><textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea></td>
                                <td class="text-center"><input class="form-control form-control-sm" id="actividad-doc" type="file"></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
        </div>

        <div class="card mt-5">
            <h4 class="ml-5">Actividades</h4>
                <div class="table-responsive">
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
                                <td class="text-center">{{$loop->iteration}}</td>
                                <td class="text-center">{{$actividad->descripcion}}</td>
                                <td class="text-center">1</td>
                                <td><input type="number" class="form-control text-center"></td>
                                <td class="text-center">{{$actividad->etiqueta}}</td>
                                <td class="text-center"><textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea></td>
                                <td><input class="form-control form-control-sm" id="actividad-doc" type="file"></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
        </div>
        <div class="card mt-5">
            <h4 class="ml-5">Observaciones</h4>
            <textarea class="form-control" rows="4" cols="12"></textarea>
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
</div>
@endsection
