@extends('layouts.template')

@section('template_title')
    Subtemas
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Subtemas') }}
                            </span>
                            <button type="button" action="{{route('plan-subtemas.create')}}" data-toggle="modal"
                                    data-target="#myModal" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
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
                                    <th>Unidad</th>
                                    <th>Subtema</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($planSubtemas as $planSubtema)
                                    <tr>
                                        <td>{{ $planSubtema->id_subtema }}</td>
                                        <td>{{ $planSubtema->nombre }}</td>
                                        <td>{{ $planSubtema->descripcion }}</td>
                                        <td>
                                            <form action="{{ route('plan-subtemas.destroy',$planSubtema->id_subtema) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button data-toggle="tooltip" data-placement="left"
                                                        title="Eliminar subtema"
                                                        type="button"
                                                        class="btn btn-danger btn-sm" style="margin-left: 10px"
                                                        onclick="confirmDeletion('{{ route('plan-subtemas.destroy',$planSubtema->id_subtema) }}')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                            <a type="button"
                                               style="margin-left:40px;margin-top:-56px;width:35px;height:32px;"
                                               href="{{ route('plan-subtemas.edit',$planSubtema->id_subtema) }}"
                                               class="btn btn-sm btn-success"><i class="far fa-edit"></i> </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $planSubtemas->links() !!}
            </div>
        </div>
    </div>
    @include("planeaciones.plan-subtemas.create")
    @include("plan-subtemas.edit")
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
