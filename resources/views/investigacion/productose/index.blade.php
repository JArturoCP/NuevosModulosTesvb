@extends('layouts.template')

@section('template_title')
    Productos Esperados
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
@endsection

@section('content')
        <div class="col-sm-12 col-md-12 text-right mb-2">
            <button type="button" data-toggle="modal" data-target="#modal-producto" class="btn btn-primary btn-rounded btn-icon">
                <i class="fas fa-plus-circle"></i> Agregar
            </button>
        </div>


        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="pill" id="tabAprobados" href="#tabProductosAprobados">Metas
                    aprobadas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" id="tabSolicitud" href="#tabRegistroProducto">Solicitud de aprobación</a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane container active" id="tabProductosAprobados">
                <div class="content-wrapper m-4">
                    <table id="table-productose" class="table table-striped hover" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Descripción</th>
                                <th>Fundamento</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productose as $producto)
                                <tr class="{{ $producto->evidencias->count() }}">
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $producto->descripcion_pe }}</td>
                                    <td>{{ $producto->fundamento }}</td>
                                    <td>
                                        <div class="row justify-content-center">
                                            {{--<div class="m-2">
                                                <a data-toggle="modal"
                                                    data-target="#modal-evidencias-producto{{ $producto->id_productose }}"
                                                    data-placement="bottom" title="Documento comprobatorio" type="button"
                                                    class="btn btn-sm btn-primary position-relative mx-1">
                                                    <i class="fas fa-bookmark text-light">
                                                        @if ($producto->evidencias->count() == 0)
                                                            <span
                                                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                        @endif
                                                    </i>
                                                </a>
                                                @include('investigacion.productose.evidencias')
                                            </div>--}}
                                            <div class="m-2">
                                                <button type="button" data-toggle="modal"
                                                    data-target="#modal-edit-producto{{ $producto->id_productose }}"
                                                    data-placement="bottom" title="Editar" type="button"
                                                    class="btn btn-sm btn-success">
                                                    <i class="far fa-edit"></i>
                                                </button>
                                                @include('investigacion.productose.edit')
                                            </div>
                                            <div class="m-2">
                                                <form
                                                    action="{{ route('investigacion-jd-productose.destroy', $producto->id_productose) }}"
                                                    method="POST" class="eliminar-producto">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i
                                                            class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                        @include('investigacion.productose.create-evidencia')
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane container active" id="tabRegistroProducto">
                <div class="content-wrapper m-4">
                    <table id="table-productose" class="table table-striped hover" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Descripción</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($solicitudProductos as $producto)
                                <tr class="{{ $producto->evidencias->count() }}">
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $producto->descripcion_pe }}</td>
                                    <td>
                                        <div class="row justify-content-center">
                                            <div class="m-2">
                                                <button type="button" data-toggle="modal"
                                                    data-target="#modal-edit-producto{{ $producto->id_productose }}"
                                                    data-placement="bottom" title="Editar" type="button"
                                                    class="btn btn-sm btn-success">
                                                    <i class="far fa-edit"></i>
                                                </button>
                                                @include('investigacion.productose.edit')
                                            </div>
                                            <div class="m-2">
                                                <button type="button" data-toggle="modal"
                                                    data-target="#modal-aprobar-producto{{ $producto->id_productose }}"
                                                    data-placement="bottom" title="Aprobar" type="button"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                @include('investigacion.productose.aprobar')
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        @include('investigacion.productose.create')

        @if ($errors->any() && old('mode_evidencia'))
            @push('scripts')
                <script type="text/javascript">
                    new bootstrap.Modal(document.getElementById('modal-evidencia{{ old('id_productose') }}')).show();
                </script>
            @endpush
        @elseif($errors->any() && old('mode_aprueba_producto'))
            @push('scripts')
                <script type="text/javascript">
                    new bootstrap.Tab(document.querySelector('#tabSolicitud')).show()
                    new bootstrap.Modal(document.getElementById('modal-aprobar-producto{{ old('mode_aprueba_producto') }}')).show();
                </script>
            @endpush
        @elseif($errors->any() && old('id_productose'))
            @push('scripts')
                <script type="text/javascript">
                    new bootstrap.Tab(document.querySelector('{{ old('estadoProducto') == 1 ? '#tabAprobados' : '#tabSolicitud' }}'))
                        .show()

                    new bootstrap.Modal(document.getElementById('modal-edit-producto{{ old('id_productose') }}')).show();
                </script>
            @endpush
        @elseif($errors->any() && old('mode'))
            @push('scripts')
                <script type="text/javascript">
                    new bootstrap.Modal(document.getElementById('modal-producto')).show();
                </script>
            @endpush
        @endif

@endsection


@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#table-productose').DataTable({
                pageLength: 5,
                lengthMenu: [
                    [5, 10, 20, -1],
                    [5, 10, 20, 'Todos']
                ],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
            });
        });
        $('.eliminar-producto').submit(function(e) {
            e.preventDefault();

            Swal.fire({
                title: '¿Esta seguro de eliminar este registro?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });
    </script>
@endpush
