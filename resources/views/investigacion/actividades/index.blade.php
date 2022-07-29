@extends('layouts.template')

@section('template_title')
    Actividades
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection

@section('content')

<div class="row content-wrapper"> 
    <!-- @foreach ($meses as $mes) -->
        <div class="col-md-4 mb-5">
            <div class="card card-user border-bottom-primary" >
                <div  class="card-body" title="{{$mes}}">
                    <!-- @if($mes->actividades == null) -->
                    <div class="text-right ">
                        <!-- @if($mes->actividades == null) -->
                            <h5><span class="h2 p-2 text-white badge bg-warning">Sin actividades</span></h5>
                        <!-- @endif -->
                    </div>
                    <!-- @endif -->
                    <div class="row no-gutters align-items-center mt-2">
                        <div class="col mr-2">
                            <h4 class="title mt-3 text-primary">{{"$mes"}}</h4>
                            <!-- <h4 class="title mt-3 text-primary">{{$mes}}</h4> -->
                        </div>
                    </div>       
                </div>

                <div class="card-footer">
                    <div class="justify-content-end row">
                        <!--Botones-->
                        <a href="#" data-toggle = "modal" data-target = "#modal-actividades-$mes" title="Acividades" class="btn btn-warning mx-1"><i class="material-icons"><i class="fas fa-users text-light"></i></i></a>
                    </div>
                </div>                                          
            </div>
        </div>
    <!-- @endforeach -->
</div>


<div class="content-wrapper m-4">
    <table id="table-actividades" class="table table-striped hover" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Protocolo</th>
                <th>Descripción</th>
                <th>Fecha de inicio</th>
                <th>Fecha de finalizacion</th>
                <th>Monto Solicitado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($actividades as $actividad)
                <tr>
                    <td>{{ $actividad->id_actividad}}</td>
                    <th>{{ $actividad->protocolo->titulo}}</th>
                    <td>{{ $actividad->descripcion}}</td>
                    <td>{{ $actividad->f_inicial}}</td>
                    <td>{{ $actividad->f_final }}</td>
                    <td>{{ $actividad->monto_solicitado}}</td>
                    <td>
                        <button type="button" data-toggle = "modal" data-target = "#confirm-delete{{ $actividad->id_actividad}}"  data-placement="left" title="Eliminar " type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                        <div class="modal fade" id="confirm-delete{{ $actividad->id_actividad}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        Eliminar Registro
                                    </div>
                                    <div class="modal-body">
                                        Esta seguro de Eliminar este Registro?
                                    </div>
                                    <div class="modal-footer" >
                                        <form action="{{route('investigacion-g-actividad.destroy',$actividad->id_actividad)}}" method="POST">
                                            <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                            {{ csrf_field() }}
                                            {{ method_field('DELETE') }}
                                            <button type="submit" class="btn btn-danger " >Eliminar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" data-toggle = "modal" data-target = "#modal-edit{{ $actividad->id_actividad}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success"><i class="far fa-edit"></i></button>
                        @include("investigacion.actividades.edit")
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@include("investigacion.actividades.create")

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
        $('#table-actividades').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });

    $('.eliminar-actividad').submit(function(e){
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

