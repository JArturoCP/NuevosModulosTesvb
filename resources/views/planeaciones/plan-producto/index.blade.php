@extends('layouts.template')
@section('template_title')
    Plan Producto
@endsection
@section('content')
    <div class="w3-container">
        <div class="w3-card-4" style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Productos esperados</h1>
                    <button type="button" data-toggle="modal" data-target="#myModal" class="btn btn-secondary">
                        <i data-toggle="tooltip" data-placement="top" title="Agregar Producto Esperado"
                           class="fas fa-plus-circle"></i>
                    </button>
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
                        <table class="table">
                            <thead class="thead">
                            <tr>
                                <th>#</th>
                                <th>Producto Esperado</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($planProductos as $planProducto)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $planProducto->descripcion }}</td>
                                    <td>
                                        <form action="{{ route('plan-productos.destroy', $planProducto->id_producto) }}"
                                              method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button data-toggle="tooltip" data-placement="left"
                                                    title="Eliminar Producto Esperado" type="button"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="confirmDeletion('{{ route('plan-productos.destroy', $planProducto->id_producto) }}')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>

                                        <button type="button" class="btn btn-secondary btn-sm" data-toggle="modal"
                                                data-target="#editModal{{ $planProducto->id_producto }}">
                                            <i class="far fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                                @include('planeaciones.plan-producto.edit', ['planProducto' => $planProducto])
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            {!! $planProductos->links() !!}
        </div>
    </div>

    @include('planeaciones.plan-producto.create')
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
            })
        }
    </script>
@endsection
