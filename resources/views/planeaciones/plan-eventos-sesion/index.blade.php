@extends('layouts.template')

@section("content")
    <div class="w3-container">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                Eventos
            </div>
            <div class="card-body">
                <a href="{{ route('plan-eventos-sesion.create') }}" class="btn btn-primary" style="margin-bottom:3px">
                    <i data-toggle="tooltip" data-placement="top" title="Nuevo Evento" class="fas fa-plus-circle"></i></a>
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($eventos as $evento)
                        <tr>
                            <td>{{ $evento->descripcion }}</td>
                            <td>
                                <a href="{{ route('plan-eventos-sesion.edit', $evento->id_evento) }}" class="btn btn-success btn-sm">
                                    <i data-toggle="tooltip" data-placement="top" title="Editar Evento" class="fas fa-edit"></i>
                                </a>
                                {{--<form method="POST" action="{{ route('plan-eventos-sesion.destroy', $evento->id_evento) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="confirmDeletion('{{ route('plan-eventos-sesion.destroy', $evento->id_evento) }}')">
                                        <i data-toggle="tooltip" data-placement="top" title="Eliminar Evento" class="fas fa-trash"></i></button>
                                </form>--}}
                                <form method="POST" action="{{route('plan-eventos-sesion.destroy',$evento->id_evento)}}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button data-toggle="tooltip" data-placement="left"
                                            title="Eliminar Evento"
                                            type="button"
                                            class="btn btn-danger btn-sm" style="margin-left: 10px"
                                            onclick="confirmDeletion('{{ route('plan-eventos-sesion.destroy',$evento->id_evento)}}')">
                                        <i class="fas fa-trash-alt"></i>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeletion(url) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminarlo!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Crear y enviar el formulario
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'POST';
                    form.innerHTML = `
                    @csrf
                    @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endsection
