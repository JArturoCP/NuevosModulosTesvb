@extends('layouts.template')

@section("libros")
    active
@endsection
@section("content")
    <div class="py-1">
        <div class="container col-12">
            <div class="row">
                <div class="d-flex">
                    <div class="card-body">
                        <div class="py-3">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h1>Tabla Roles<br></h1>
                                            </div>
                                            <div class="my-1 col-10">
                                                <a href="{{route('roles.create')}}" class="btn btn-primary">Agregar Rol</a>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered ">
                                                            <thead class="thead-dark">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Rol</th>
                                                                <th>Opciones</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($roles as $datos)
                                                                <tr>
                                                                    <th>{{$loop->index+1}}</th>
                                                                    <td>{{$datos->name}}</td>
                                                                    <td>
                                                                        <button style="background: green"><a href="{{route('roles.edit',$datos->id)}}" class="btn btn-sm" style="background: green"><font color="white">Editar</font></a></button>
                                                                        <form method="POST" action="{{route('roles.destroy',$datos->id)}}">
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
