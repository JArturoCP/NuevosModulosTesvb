<table class="table">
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
            <td>{{ $datos->name }}</td>
            <td>{{ $datos->email }}</td>
            <td>
                @if(!empty($datos->getRoleNames()))
                    @foreach($datos->getRoleNames() as $rolName)
                        <h5>{{ $rolName }}</h5>
                    @endforeach
                @endif
            </td>
            <td style="display: flex">
                <a data-toggle="tooltip" data-placement="bottom" title="Editar usuario" type="button" href="{{ route('usuarios.edit', $datos->id) }}" class="btn btn-sm btn-success">
                    <i class="far fa-edit"></i>
                </a>
                <form method="POST" action="{{ route('usuarios.destroy', $datos->id) }}" style="width: auto">
                    @csrf
                    @method('delete')
                    <button data-toggle="tooltip" data-placement="left" title="Eliminar usuario" type="submit" class="btn btn-danger btn-sm" style="margin-left: 10px">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $usuarios->appends(['busqueda' => $busqueda])->links('pagination::bootstrap-4') }}
