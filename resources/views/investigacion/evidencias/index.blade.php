@extends('layouts.template')

@section('template_title')
    Evidencias
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Evidencias') }}
                            </span>
                            <button type="button"  data-toggle="modal" data-target="#modal_evidencias" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                       
                        <table class="table table-light">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                    
                                </tr>
                            </thead>

                             <tbody>

                                @foreach ($evidencias as $evidencia)

                                <tr>
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{ $evidencia->descripcion_ev}}</td>

                                                <td>
                                                    <button type="button" data-toggle = "modal" data-target = "#confirm-delete{{ $evidencia->id_evidencia}}"  data-placement="left" title="Eliminar " type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                    <div class="modal fade" id="confirm-delete{{ $evidencia->id_evidencia}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    Eliminar Registro
                                                                </div>
                                                                <div class="modal-body">
                                                                    Esta seguro de Eliminar este Registro?
                                                                </div>
                                                                <div class="modal-footer" >
                                                                    <form action="{{route('evidencias.destroy',$evidencia->id_evidencia)}}" method="POST">
                                                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                        {{ csrf_field() }}
                                                                        {{ method_field('DELETE') }}
                                                                        <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="button" data-toggle = "modal" data-target = "#modal-evidencias"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success"><i class="far fa-edit"></i></button>
                                                </td>                    
                                </tr>
                                @include("investigacion.evidencias.edit")
                                @endforeach
                            </tbody>
                        </table>     
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include("investigacion.evidencias.create")
   
   

@endsection