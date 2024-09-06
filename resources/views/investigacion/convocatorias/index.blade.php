@extends('layouts.template')

@section('template_title')
    Convocatorias
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" data-target="#modal-convocatoria" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>

<div class="content-wrapper m-4">
    <table id="table-convocatoria" class="table table-striped hover" style="width:100%">
        <thead >
            <tr>
                <th class="text-center">#</th>
                <th class="text-center">Tipo</th>
                <th>Convocatoria</th>
                <th class="text-center">Fecha de Inicio</th>
                <th class="text-center">Fecha de Término</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($convocatorias as $convocatoria)
            <tr>
                <td class="text-center">{{ $loop->iteration}}</td>

                <td class="text-center">{{ $convocatoria->estadoconv->desc_estado }}</td>

                <td>{{ $convocatoria->observaciones}}</td>
                <td class="text-center">{{ $convocatoria->fecha_inicio}}</td>
                <td class="text-center">{{ $convocatoria->fecha_fin}}</td>
                <td>
                    <div class="row justify-content-center">
                        <div class="m-2">
                            @include('investigacion.componentes.documentos',
                                ['modal' => 'documento-convocatoria-'.$convocatoria->id_convocatoria,
                                'propietario_id' => $convocatoria->id_convocatoria,
                                'propietario_type' => 'App\Models\investigacion\InvConvocatoria',
                                'propietario' => $convocatoria,
                                'class_boton' => 'btn-sm',
                                'evaluacion' => false])
                        </div>
                        <div class="m-2">
                            <button type="button" data-toggle = "modal" data-target = "#modal-edit-convocatoria{{ $convocatoria->id_convocatoria}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                                <i class="far fa-edit"></i>
                            </button>
                            @include("investigacion.convocatorias.edit")
                        </div>
                        <div class="m-2">
                            <form action="{{ route('investigacion-g-convocatoria.destroy', $convocatoria->id_convocatoria) }}" method="POST" class="eliminar-convocatoria">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                            </form>

                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@include("investigacion.convocatorias.create")

@if($errors->any() && old("id_convocatoria"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-convocatoria{{old("id_convocatoria")}}')).show();
        </script>
    @endpush
@elseif($errors->any() && old("propietario_id"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('documento-convocatoria-{{old("propietario_id")}}')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-convocatoria')).show();
        </script>
    @endpush
@endif

@endsection

@push('scripts')
    <!-- Incluir Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            $('#table-convocatoria').DataTable({
                pageLength: 5,
                lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
            });
        });

        $('.eliminar-convocatoria').submit(function(e){
            e.preventDefault();
            Swal.fire({
                title: '¿Está seguro de eliminar este registro?',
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
            });
        });

        $('.eliminar-documento').submit(function(e){
            e.preventDefault();
            Swal.fire({
                title: '¿Está seguro de eliminar este documento?',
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

