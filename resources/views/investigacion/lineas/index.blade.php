@extends('layouts.template')

@section('template_title')
    Líneas
@endsection
@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection


@section('content')


    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Lineas de Investigacion') }}
                            </span>
                            <button type="button"  data-toggle="modal" data-target="#modal_lineas" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">

                        <table id="table-lineas" class="table table-striped hover" style="width:100%">
                            <thead>
                                <tr>
                                <th class="text-center">#</th>
                                <th>Descripción de la línea</th>
                                <th class="text-center">Acciones</th>

                                </tr>
                            </thead>

                             <tbody>

                                @foreach ($lineas as $linea)

                                <tr>
                                                <td>{{ $loop->iteration}}</td>
                                                <td>{{ $linea->descripcion_l }}</td>


                                                <td>

                                                <button type="button" data-toggle = "modal" data-target = "#confirm-delete{{ $linea->id_linea}}"  data-placement="left" title="Eliminar " type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                                <div class="modal fade" id="confirm-delete{{ $linea->id_linea}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                Eliminar Registro
                                                            </div>
                                                            <div class="modal-body">
                                                                ¿Esta seguro de eliminar este registro? La línea se borrara de forma permanente
                                                            </div>
                                                            <div class="modal-footer" >
                                                                <form action="{{route('investigacion-linea.destroy',$linea->id_linea)}}" method="POST">
                                                                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                    {{ csrf_field() }}
                                                                    {{ method_field('DELETE') }}
                                                                    <button type="submit" class="btn btn-danger " >Sí, Eliminar</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button type="button" data-toggle = "modal" data-target = "#modal_edit_lineas{{ $linea->id_linea}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success"><i class="far fa-edit"></i></button>
                                                     @include("investigacion.lineas.edit") 
                                                </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @include("investigacion.lineas.create")
    
@if($errors->any())
    @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('modal_lineas{{old("id_linea")}}')).show();
                new bootstrap.Modal(document.getElementById('modal_edit_lineas{{old("id_linea")}}')).show();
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
        $('#table-lineas').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });

    $('.eliminar-linea').submit(function(e){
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

