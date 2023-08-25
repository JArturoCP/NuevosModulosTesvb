@extends('layouts.template')

@section('template_title')
    Convenios
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')
<div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" data-target="#modal-create-convenio" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>

<div class="row">
    @foreach ($convenios as $convenio)

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 {{$convenio->convenio!=null?'alert-success':'alert-danger'}}">
                <div class="card-body">
                <div class="row justify-content-end">
                    <div class="mx-1">
                        <a  data-toggle="modal" data-target="#modal-edit-file{{$convenio->id_proyectov}}" data-placement="bottom" class="btn btn-sm btn-info">
                            <i class="far fa-file-pdf"></i>
                        </a>
                        @include("investigacion.convenios.updateFile")
                    </div>
                    <div class="mx-1">
                        <a data-toggle = "modal" data-target = "#modal-edit-convenio{{$convenio->id_proyectov}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                            <i class="far fa-edit"></i>
                        </a>
                       @include("investigacion.convenios.edit")
                    </div>
                    <div class="mx-1">
                        <form action="{{route('investigacion-jd-convenios.destroy', $convenio )}}" method="POST" class="eliminar-convenio">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>

                    </div>
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">

                            <div class="row no-gutters align-items-center">
                                <div class="col-12 text-xs font-weight-bold text-info text-uppercase mb-1">Institución
                                </div>
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{$convenio->desc_institucion}}</div>
                                </div>
                            </div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-12 text-xs font-weight-bold text-info text-uppercase mb-1">Términos de convenio
                                </div>
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{$convenio->terminos_convenio}}</div>
                                </div>
                            </div>
                            @if($convenio->convenio!=null)
                                <div class="row no-gutters align-items-center">
                                    <div class="col-12 text-xs font-weight-bold text-info text-uppercase mb-1">Ver Convenio
                                    </div>
                                    <div class="col-auto">
                                        <a  href="{{asset('storage/'.$convenio->convenio)}}" target="_blank" class="btn btn-xl btn-info">
                                            <i class="fas fa-file-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@include("investigacion.convenios.create")

@if($errors->any() && old("editDatos"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-convenio{{old("editDatos")}}')).show();
        </script>
    @endpush
@elseif($errors->any() && old("editFile"))
        @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('modal-edit-file{{old("editFile")}}')).show();
            </script>
        @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-create-convenio')).show();
        </script>
    @endpush
@endif


@endsection

@push('scripts')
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

    $('.eliminar-convenio').submit(function(e){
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

