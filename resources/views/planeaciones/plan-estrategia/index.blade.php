@extends('layouts.template')
@section('template_title')
    Plan estrategias
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Estrategias') }}
                            </span>
                            <button type="button" data-toggle="modal" data-target="#open_modal_estrategia"
                                    class="btn btn-secondary">
                                <i data-toggle="tooltip" data-placement="top" title="Agregar Estrategia"
                                   class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>Descripción</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($planEstrategias as $planEstrategia)
                                    <tr>
                                        <th>{{ $loop->index + 1 }}</th>
                                        <td>{{ $planEstrategia->estrategias }}</td>
                                        <td>
                                            <form action="{{ route('plan-estrategia.destroy', $planEstrategia->id_estrategia) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button data-toggle="tooltip" data-placement="left" title="Eliminar estrategia" type="button" class="btn btn-danger btn-sm" onclick="confirmDeletion('{{ route('plan-estrategia.destroy', $planEstrategia->id_estrategia) }}')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>

                                            <button type="button" data-toggle="modal" data-target="#editModal{{ $planEstrategia->id_estrategia }}" class="btn btn-secondary btn-sm" style="display: inline-block;">
                                                <i data-toggle="tooltip" data-placement="top" title="Editar Estrategia" class="far fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @include('planeaciones.plan-estrategia.edit', ['planEstrategia' => $planEstrategia])
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
                        <div class="pagination-wrapper">
                            {{ $planEstrategias->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include("planeaciones.plan-estrategia.create")

    <style>

        .pagination {
            display: flex;
            justify-content: center;
            padding-left: 0;
            list-style: none;
            border-radius: 0.25rem;
        }

        .pagination li {
            margin: 0 5px;
        }

        .pagination li a, .pagination li span {
            color: #007bff;
            text-decoration: none;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
        }

        .pagination li a:hover, .pagination li span:hover {
            background-color: #f8f9fa;
            border-color: #e9ecef;
        }

        .pagination li.active span {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }

    </style>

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
                    var form = document.createElement('form');
                    form.action = url;
                    form.method = 'POST';
                    form.innerHTML = `@csrf @method('DELETE')`;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endsection
