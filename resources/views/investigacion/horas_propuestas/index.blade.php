@extends('layouts.template')

@section('template_title')
    Líneas
@endsection

@section('content')
    <div class="col-sm-12 col-md-12 text-right mb-2">
        <button type="button" data-toggle="modal" data-target="#modal-horasPro"
                class="btn btn-primary btn-rounded btn-icon">
            <i class="fas fa-plus-circle"></i> Agregar
        </button>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            LLenar todos los campos
        </div>
    @endif
    <div class="content-wrapper m-4">
        <div class="row">
            <div class="col-md-10 col-sm-12 offset-1">

                <table id="table-lineas" class="table table-striped hover" style="width:100%">
                    <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Nombre</th>
                        <th class="text-center">Sugerencia Horas Anterior</th>
                        <th>Horas Asignadas Periodo Actual</th>
                        <th class="text-center">Sugerencia Horas</th>
                        <th class="text-center">Detalles proyecto</th>

                    </tr>
                    </thead>

                    <tbody>
                        @foreach ($investigadores as $investigador)
                            <tr>
                                <td class="text-right">{{$loop->iteration}}</td>
                                <td class="">{{ $investigador->nombre }}</td>
                                <td  class="text-center">{{$investigador->getBackHour()->cantidad_horas??"NA"}}</td>
                                <td class="text-center">{{$investigador->getAssignedHour()??"NA"}}</td>
                                <td class="{{!old("totalHoras.".$investigador->id_investigador)&&$investigador->getHour()==null?"text-danger":"text-success"}}">
                                    <div class="mb-1">
                                        <label for="horas{{$investigador->id_investigador}}" class="form-label">Horas:</label>
                                        <input type="text" name="totalHoras[{{$investigador->id_investigador}}]" class="form-control" id="horas{{$investigador->id_investigador}}"
                                               placeholder="" value="{{old("totalHoras.".$investigador->id_investigador)?old("totalHoras.".$investigador->id_investigador):($investigador->getHour()->cantidad_horas??0)}}">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="#" data-toggle="modal"
                                       data-target="#modal-tarjeta-tecnica-{{$investigador->id_investigador}}"
                                       title="Tarjeta Técnica"
                                       class="btn btn-light position-relative mx-1">
                                        <i class="fas fa-tasks"></i>
                                    </a>
                                    @include("investigacion.horas_propuestas.tarjeta-tecnica")
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <form action="" method="post">
                    @csrf
                    <button type="submit" class="btn btn-success">Guardar</button>
                </form>
            </div>
        </div>

    </div>
    @include("investigacion.horas_propuestas.create")
@endsection

