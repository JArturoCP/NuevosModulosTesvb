@extends('layouts.template')

@section("plan")
    active
@endsection
@section("content")
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Roles de Usuario</h1>
                    <a href="{{route('roles.create')}}" class="btn btn-primary">
                        <i data-toggle="tooltip" data-placement="top" title="Nuevo rol" class="fas fa-plus-circle"></i></a>
                </div>
            </header>
            <div class="w3-container">
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  ">
                            <thead class="thead">
                            <tr>
                                <th>#</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($roles as $datos)
                                <tr>
                                    <th>{{$loop->index+1}}</th>
                                    <td>{{$datos->name}}</td>
                                    <td style="display: flex">
                                        <a data-toggle="tooltip" data-placement="bottom"
                                           title="Editar rol"
                                           type="button"
                                           href="{{route('roles.edit',$datos->id)}}"
                                           class="btn btn-sm btn-success"><i class="far fa-edit"></i>
                                        </a>

                                        <form method="POST" action="{{route('roles.destroy',$datos->id)}}">
                                            @csrf
                                            @method('delete')
                                            <button data-toggle="tooltip" data-placement="left"
                                                    title="Eliminar rol"
                                                    type="submit"
                                                    class="btn btn-danger btn-sm" style="margin-left: 10px"
                                                    onclick="return confirm('¿Estás seguro de eliminar este rol?')">
                                                <i class="fas fa-trash-alt">
                                                </i>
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
@endsection
