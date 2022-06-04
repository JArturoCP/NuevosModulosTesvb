@extends('layouts.template')

@section('template_title')
    Lineas
@endsection

@section('content')
<h1 class="h3 mb-0 text-gray-800">Lineas</h1>

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Lineas de Investigacion') }}
                            </span>
                            <button type="button"  data-toggle="modal" data-target="#modal_lineas" class="btn btn-success btn-rounded btn-icon">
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
                             
                                @foreach ($lineas as $linea)

                                <tr>
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{ $linea->descripcion_l }}</td>
                                              

                                                <td>
                                               
                                                <button type="button" data-toggle = "modal" data-target = "#confirm-delete{{ $linea->id_linea}}"  data-placement="left" title="Eliminar " type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                <div class="modal fade" id="confirm-delete{{ $linea->id_linea}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                Eliminar Registro
                                                            </div>
                                                            <div class="modal-body">
                                                                Esta seguro de Eliminar este Registro?
                                                            </div>
                                                            <div class="modal-footer" >
                                                                <form action="{{route('lineas.destroy',$linea->id_linea)}}" method="POST">
                                                                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                    {{ csrf_field() }}
                                                                    {{ method_field('DELETE') }}
                                                                    <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                              
                                                <button type="button" data-toggle = "modal" data-target = "#modal-edit{{ $linea->id_linea}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success"><i class="far fa-edit"></i></button>
                                                    @include("investigacion.lineas.edit")
                                                </td>                    
                                </tr>
                                @endforeach
                            </tbody>
                        </table>     
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include("investigacion.lineas.create")

@endsection