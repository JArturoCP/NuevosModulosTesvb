@extends('layouts.template')

@section("usuarios")
    active
@endsection
@section("content")
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Usuarios</h1>
                    <input type="text" id="buscador" placeholder="Buscar usuario...">
                    <a href="{{route('usuarios.create')}}" class="btn btn-primary"><i data-toggle="tooltip"
                                                                                      data-placement="top" title="Nuevo Usuario" class="fas fa-plus-circle"></i>
                    </a>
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
                                    <td style="display: flex">
                                        <a data-toggle="tooltip" data-placement="bottom"
                                           title="Editar usuario"
                                           type="button"
                                           href="{{route('usuarios.edit',$datos->id)}}"
                                           class="btn btn-sm btn-success"><i class="far fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{route('usuarios.destroy',$datos->id)}}" style="width: auto">
                                            @csrf
                                            @method('delete')
                                            <button data-toggle="tooltip" data-placement="left"
                                                    title="Eliminar usuario"
                                                    type="submit"
                                                    class="btn btn-danger btn-sm" style="margin-left: 10px">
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
    <script>
        const buscador = document.getElementById('buscador');
        const tabla = document.querySelector('table tbody');

        buscador.addEventListener('keyup', function(e) {
            const term = e.target.value.toLowerCase();
            const filas = tabla.getElementsByTagName('tr');

            Array.from(filas).forEach(function(fila) {
                const nombre = fila.getElementsByTagName('td')[0].textContent.toLowerCase();
                const email = fila.getElementsByTagName('td')[1].textContent.toLowerCase();
                const rol = fila.getElementsByTagName('td')[2].textContent.toLowerCase();
                const coincide = nombre.indexOf(term) > -1 || email.indexOf(term) > -1 || rol.indexOf(term) > -1;

                if (coincide) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    </script>
@endsection
