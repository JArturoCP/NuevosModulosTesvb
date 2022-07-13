@extends('layouts.template')

@section('template_title')
    Resultados
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection

@section('content')
<div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" data-target="#modal-resultado    " class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div> 

<div class="row"> 
    @foreach ($resultados as $resultado)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                <div class="row justify-content-end">
                    <div class="mx-1">
                        <button type="button" data-toggle = "modal" data-target = "#modal-edit-resultado{{ $resultado->id_resultado}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                            <i class="far fa-edit"></i>
                        </button>
                        @include("investigacion.resultados.edit")
                    </div>
                    <div class="mx-1">
                        <form action="{{route('investigacion-resultado.destroy', $resultado->id_resultado )}}" method="POST" class="eliminar-aspecto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                        
                    </div>  
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Resultado
                            </div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{$resultado->descripcion_r}}</div>
                                </div>
                            </div>
                        </div>
                    </div>       
                </div>
            </div>
        </div>
    @endforeach
</div>
    <!-- <div class="content-wrapper m-4">
    <table id="table-aspectos" class="table table-striped hover" style="width:100%">
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th>Descripción</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($resultados as $resultado)
            <tr>
                <td class="text-center">{{ $loop->iteration}}</td>
                <td>{{ $resultado->descripcion_r }}</td>
                <td>
                    <div class="row justify-content-center">
                        <div class="m-2">
                            <form action="{{route('investigacion-resultado.destroy', $resultado->id_resultado )}}" method="POST" class="eliminar-aspecto">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                        <div class="m-2">
                            <button type="button" data-toggle = "modal" data-target = "#modal-edit-resultado{{ $resultado->id_resultado}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                                <i class="far fa-edit"></i>
                            </button>
                            @include("investigacion.resultados.edit")
                        </div>
                    </div>
                </td>                    
            </tr>
            @endforeach
        </tbody>
    </table>  
</div> -->

@include("investigacion.resultados.create")

@if($errors->any() && old("id_resultado"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-resultado{{old("id_resultado")}}')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-resultado')).show();
        </script>
    @endpush
@endif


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

