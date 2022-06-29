@extends('layouts.template')

@section('template_title')
    Roles
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Roles') }}
                            </span>


                            <button type="button"  data-toggle="modal" data-target="#mod_rol" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                                </button>
                            </div>
                        </div>
                        @if ($message = Session::get('success'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif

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

                                @foreach ($roles as $rol)

                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$rol->descripcion_r}}</td>


                                            <td>
                                                <button type="button" data-toggle = "modal" data-target = "#confirm-delete{{$rol->id_rol}}"  data-placement="left" title="Eliminar " type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                <div class="modal fade" id="confirm-delete{{$rol->id_rol}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                Eliminar Registro
                                                            </div>
                                                            <div class="modal-body">
                                                                Esta seguro de Eliminar este Registro?
                                                            </div>
                                                            <div class="modal-footer" >
                                                                <form action="{{route('roles.destroy',$rol->id_rol)}}" method="POST">
                                                                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                    {{ csrf_field() }}
                                                                    {{ method_field('DELETE') }}
                                                                    <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                              
                                               
                                                <button type="button" data-toggle = "modal" data-target = "modal-edit{{$rol->id_rol}}"  data-placement="bottom" title="Editar " type="button" class="btn btn-sm btn-success"><i class="far fa-edit"></i></button>
                                                @include("investigacion.roles.edit")
                                                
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
@include("investigacion.roles.create")


@endsection
