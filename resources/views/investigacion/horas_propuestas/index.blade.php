@extends('layouts.template')

@section('template_title')
    Líneas
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="col-sm-12 col-md-12 text-right mb-2">
        <button type="button" data-toggle="modal" data-target="#modal-horasPro"
                class="btn btn-primary btn-rounded btn-icon">
            <i class="fas fa-plus-circle"></i> Agregar
        </button>
    </div>
    <div class="content-wrapper m-4">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                @foreach ($investigadores as $investigador)
                    <div class="card card-block m-2 shadow-lg">
                        <h5 class="text-right"># {{$loop->iteration}}</h5>
                        <p class="font-weight-bold">Investigador</p>
                        <p class="">{{ $investigador->name }}</p>
                        <p class="font-weight-bold">Horas actuales</p>
                        <p></p>
                        <p class="font-weight-bold">Horas propuestas</p>
                        <input type="text" class="form-control" placeholder="Ingrese horas">
                        <br>
                        <p class="font-weight-bold">Detalles de proyectos</p>
                        <button type="submit" data-toggle="modal" data-target="#modal-proyectos"
                                class="btn btn-warning btn-sm" title="Proyectos"><i class="fas fa-list-ul"></i></button>
                        <br>
                        <div class="row justify-content">
                            <div class="mx-2">
                                <button type="button" data-toggle="modal"
                                        data-target="#modal_edit_lineas{{--{{ $linea->id_linea}}--}}"
                                        data-placement="bottom" title="Editar" type="button"
                                        class="btn btn-sm btn-success">
                                    <i class="far fa-edit"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @include("investigacion.horas_propuestas.edit")
                @endforeach
            </div>
        </div>

    </div>
    @include("investigacion.horas_propuestas.create")
@endsection


<div class="modal fade hide" id="modal-proyectos">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="row content-wrapper">
                @foreach($proyectos as $protocolo)
                    <div class="col-md-6 mb-3 ">
                        <div class="card card-user border-bottom-primary m-4 mr-3 ml-3">
                            <div class="card-body" title="{{$protocolo->titulo}}">
                                <div class="row no-gutters align-items-center mt-2">
                                    <div class="col mr-1">
                                        <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                                        <div class="text-md text-primary mb-1">Clave Registro:
                                            <span
                                                class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                                        </div>
                                        <div class="text-md text-primary mb-1">Linea:
                                            <span
                                                class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                                        </div>
                                        <div class="text-md  text-primary mb-1">Fecha Inicio:
                                            <span
                                                class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                                        </div>
                                        <div class="text-md  text-primary mb-1">Fecha Termino:
                                            <span
                                                class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                                        </div>
                                        <div class="text-md  text-primary mb-1">Resumen:
                                            <span
                                                class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
