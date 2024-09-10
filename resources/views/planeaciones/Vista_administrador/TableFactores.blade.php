@extends('layouts.template')

@section("Administrador")
    active
@endsection
@section("content")
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;text-align: center">Factores de Evaluación</h1>
                    <a href="{{route('factores.create')}}" class="btn btn-primary">
                        <i data-toggle="tooltip" data-placement="top" title="Agregar Factor" class="fas fa-plus-circle" ></i></a>
                </div>
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif
            </header>
            <div class="w3-container">

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table  ">
                            <thead class="thead">
                            <tr>
                                <th>#</th>
                                <th>Factores</th>
                                <th>Ejes</th>
                                <th>Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($factores as $f)
                                <tr>

                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$f->desc_factor}}</td>
                                    <td>{{$f->getEjes->descripcion??'Sin eje'}}</td>
                                    <td style="display: flex">
                                        <a data-toggle="tooltip" data-placement="bottom"
                                           title="Editar eje"
                                           type="button"
                                           href="{{route('factores.edit',$f->id_factor)}}"
                                           class="btn btn-sm btn-success"><i class="far fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{route('factores.destroy',$f->id_factor)}}">
                                            @csrf
                                            @method('delete')
                                            <button data-toggle="tooltip" data-placement="left"
                                                    title="Eliminar factor"
                                                    type="button"
                                                    class="btn btn-danger btn-sm" style="margin-left: 10px"
                                                    onclick="confirmDeletion('{{ route('factores.destroy',$f->id_factor) }}')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-wrapper">
                        {{ $factores->links('pagination::bootstrap-4') }}
                    </div>

                </div>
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
