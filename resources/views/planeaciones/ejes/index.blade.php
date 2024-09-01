@extends('layouts.template')

@section("libros")
    active
@endsection
@section("content")
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Ejes de Evaluación</h1>
                    <a href="{{route('ejes.create')}}" class="btn btn-primary">
                        <i data-toggle="tooltip" data-placement="top" title="Nuevo Eje" class="fas fa-plus-circle"></i></a>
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
                                <th>Eje</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($ejes as $datos)
                                <tr>
                                    <th>{{$loop->index+1}}</th>
                                    <td>{{$datos->descripcion}}</td>
                                    <td style="display: flex">
                                        <a data-toggle="tooltip" data-placement="bottom"
                                           title="Editar eje"
                                           type="button"
                                           href="{{route('ejes.edit',$datos->id)}}"
                                           class="btn btn-sm btn-success"><i class="far fa-edit"></i>
                                        </a>

                                        <form method="POST" action="{{route('ejes.destroy',$datos->id)}}">
                                            @csrf
                                            @method('delete')
                                            <button data-toggle="tooltip" data-placement="left"
                                                    title="Eliminar eje"
                                                    type="submit"
                                                    class="btn btn-danger btn-sm" style="margin-left: 10px"
                                                    onclick="return confirm('¿Estás seguro de eliminar este eje?')">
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
