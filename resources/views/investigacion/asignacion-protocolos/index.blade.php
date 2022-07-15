@extends('layouts.template')

@section('template_title')
    Asignación de Protocolos
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection

@section('content')
{{-- <div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" data-target="#modal-aspecto" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>   --}}

<div class="content-wrapper m-4">
    <table id="table-aspectos" class="table table-striped hover" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Protocolo</th>
                <th>Descripción</th>
                <th>Asignar</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($protocolos as $protocolo)
                <tr>
                    <td>{{ $loop->iteration}}</td>
                    <td>{{ $protocolo->titulo }}</td>
                    <td>{{ $protocolo->resumen }}</td>
                    {{-- <td>
                        <div class="row justify-content-center">
                            <div class="m-2">
                                <form action="{{route('investigacion-jd-aspecto.destroy', $aspecto->id_aspecto )}}" method="POST" class="eliminar-aspecto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                            <div class="m-2">
                                <button type="button" data-toggle = "modal" data-target = "#modal-edit-aspecto{{ $aspecto->id_aspecto}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                                    <i class="far fa-edit"></i>
                                </button>
                                @include("investigacion.aspectos.edit")
                            </div>
                        </div>
                    </td>                     --}}
                    <td>Aqui asignar</td>
                </tr>
            @endforeach
        </tbody>
    </table>  
</div>

{{-- @include("investigacion.aspectos.create") --}}

{{-- @if($errors->any() && old("id_aspecto"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-aspecto{{old("id_aspecto")}}')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-aspecto')).show();
        </script>
    @endpush
@endif --}}

@endsection

@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>


<script type="text/javascript">
    $(document).ready( function () {
        $('#table-aspectos').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });

    $('.eliminar-aspecto').submit(function(e){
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
