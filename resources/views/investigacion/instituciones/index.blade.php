@extends('layouts.template')

@section('template_title')
    Instituciones
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

<div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button" data-toggle="modal" data-target="#modal-institucion" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>

<div class="content-wrapper m-4">
    <table id="table-valores" class="table table-striped hover" style="width:100%">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nombre</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($instituciones as $institucion)
            <tr class="table-sm">
                <td class="text-center">{{ $loop->iteration}}</td>
                <td>{{ $institucion->desc_institucion }}</td>
                <td>
                    <div class="row justify-content-center">
                    <div class="m-2">
                            @include('investigacion.componentes.documentos',
                                ['modal' => 'documento-institucion-'.$institucion->id_institucion,
                                'propietario_id' => $institucion->id_institucion,
                                'propietario_type' => 'App\Models\investigacion\InvInstituciones',
                                'propietario' => $institucion,
                                'evaluacion' => true,
                                'registro' => true])
                        </div>
                    <div class="m-2">
                            <button type="button" data-toggle = "modal" data-target = "#modal-edit-institucion{{ $institucion->id_institucion}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                                <i class="far fa-edit"></i>
                            </button>
                            @include("investigacion.instituciones.instituciones-edit")
                        </div>
                    <div class="m-2">
                        <form action="{{route('instituciones-jd-instituciones.destroy', $institucion->id_institucion)}}" method="POST" class="eliminar-institucion">
    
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

@include("investigacion.instituciones.create")

@if($errors->any() && old("id_institucion"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-institucion{{old("id_institucion")}}')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-institucion')).show();
        </script>
    @endpush
@endif

@endsection

@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>


<script type="text/javascript">
    $(document).ready( function () {
        $('#table-institucion').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });

    $('.eliminar-institucion').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de eliminar este registro?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Eliminar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
</script>

@endsection
