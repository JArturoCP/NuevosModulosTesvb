 <!--  eldrich -->
@extends('layouts.template')

@section('template_title')
    Registrar protocolo
@endsection

@section('content')


    <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <div style="display: flex; justify-content: space-between; align-items: center;">

                                <span id="card_title">
                                    {{ __('Protocolos') }}
                                </span>


                                <button type="button" title="Agregar nuevo protocolo" data-toggle="modal" data-target="#modal_prot" class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                                </button>
                            </div>
                        </div>
                        @if ($message = Session::get('success'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif
                    <!--body-->
                            <div class="card-body"  >                            
                                    @if (session('success'))
                                    <div class="alert alert-success" role="success">
                                    {{ session('success') }}
                                    </div>
                                    @endif          
                                    <table id="table-lineas" class="table table-striped hover" style="width:100%">
                                        <thead>
                                            <tr>
                                            <th class="text-center">#</th>
                                            <th>Descripción del protocolo</th>
                                            <th class="text-center">Acciones</th>
            
                                            </tr>
                                        </thead>
            
                                         <tbody>              
                                        @foreach ($protocolos as $protocolo)
                                        <div class="col-md-4">

                                            <div class="card card-user" >

                                                <div  class="card-body" title="{{$protocolo->titulo}}">

                                                    <p class="card-text">
                                                    <div class="author">
                                                        <a href="{{ route('protocolos.show', $protocolo -> $id_protocolo) }}">

                                                        <h5 class="title  mt-3">{{$protocolo->$titulo}}</h5>
                                                        </a>
                                                        <p class="description "><br>
                                                        <label  for="f_inicio">Fecha de inicio</label>

                                                        <br>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</p>
                                                        <label for="f_fin">Fecha de termino</label>
                                                        <br>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</p>

                                                        <label for="">Línea</label>
                                                        <br  value="{{$protocolo->id_linea}}">{{$protocolo->descripcion_l}}</p>

                                                    </div>
                                                    </p>
                                                </div>

                                                <div class="card-footer">
                                                    <div class="button-container">
                                                    <!--Botones-->
                                                    <a href="{{ asset('storage/files/'.$protocolo->archivo_pdf)}}" class="btn btn-success" ><i class="material-icons" title="Ver PDF"><i class="fas fa-file"></i></i></a>
                                                    <a href="{{ route('protocolos.show', $protocolo->id_protocolo) }}" class="btn btn-info" title="Agregar Actividades" ><i class="fas fa-clipboard"></i></a>
                                                    <a href="#" data-toggle = "modal" data-target = "#modal-edit2{{$protocolo->id_protocolo}}" title="Editar" class="btn btn-warning"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                                                    @include("investigacion.protocolos.edit")
                                                    <!--Modal Delete-->
                                                    <button type="button" rel="tooltip" data-toggle = "modal" data-target = "#confirm-delete{{ $protocolo->id_protocolo}}"  data-placement="left" title="Eliminar "  type="submit" class="btn btn-danger"><i class="fas fa-trash"></i></button>
                                                        <div class="modal fade" id="confirm-delete{{ $protocolo->id_protocolo}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        Eliminar registro
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        ¿Esta seguro de eliminar este registro? El protocolo se borrara de forma permanente
                                                                    </div>
                                                                    <div class="modal-footer" >
                                                                        <form action="{{ route('protocolos.destroy', $protocolo->id_protocolo) }}" method="POST">
                                                                            <button type="button" class="btn btn-primary" data-dismiss="modal">Cancelar</button>
                                                                            {{ csrf_field() }}
                                                                            {{ method_field('DELETE') }}
                                                                            <button type="submit" class="btn btn-danger " >Eliminar</button>
                                                                        </form>
                                                                    </div>                                                               
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>                                          
                                        </div>
                                    </div>
                                            @endforeach
                                    </div>
                                </table>
                                </div><!--end card user-->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@include("investigacion.protocolos.create")

@if($errors->any())
            @push("scripts")
                <script type="text/javascript">
                    new bootstrap.Modal(document.getElementById('modal-edit2{{old("id_protocolo")}}')).show();
                </script>
            @endpush
@endif

@if($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal_prot{{old("id_protocolo")}}')).show();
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
        $('#table-protocolo').DataTable({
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
