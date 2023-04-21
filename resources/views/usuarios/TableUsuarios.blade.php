@extends('layouts.template')

@section("usuarios")
    active
@endsection
@section("content")
    <div class="py-1">
        <div class="container col-12">
            <div class="row">
                <div class="d-flex justify-content-center card">
                    <div class="card-body">
                        <div class="py-3">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h1>Tabla Usuarios<br></h1>
                                            </div>

                                            <div class="my-1 col-10">
                                                <a href="{{route('usuarios.create')}}" class="btn btn-primary">Agregar Usuario</a>
                                            </div>


                                            <div class="row py-1">
                                                <div class="col-md-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered ">
                                                            <thead class="thead-dark">
                                                            <tr>
                                                                <th>Nombre</th>
                                                                <th>Correo</th>
                                                                <th>Rol</th>
                                                                <th>Acciones</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($usuarios as $datos)
                                                                <tr>
                                                                    <td>{{$datos->name}}</td>
                                                                    <td>{{$datos->email}}</td>
                                                                    <td>@if(!empty($datos->getRoleNames()))
                                                                            @foreach($datos->getRoleNames() as $rolName)
                                                                                <h5>{{$rolName}}</h5>
                                                                            @endforeach
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <button style="background: green"><a href="{{route('usuarios.edit',$datos->id)}}" class="btn btn-sm" style="background: green"><font color="white">Editar</font></a></button>
                                                                        <form method="POST" action="{{route('usuarios.destroy',$datos->id)}}">
                                                                            @csrf
                                                                            @method('delete')
                                                                            <button style="background: #e74a3a">
                                                                                <a class="btn btn-danger btn-sm">Borrar</a>
                                                                            </button>
                                                                        </form>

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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
