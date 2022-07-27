 <!--  eldrich -->
@extends('layouts.template')

@section('template_title')
    Registrar protocolo
@endsection

@section('content')

<div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" title="Agregar nuevo protocolo" data-toggle="modal" data-target="#modal-protocolo" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div> 
<div class="row content-wrapper"> 
    @foreach ($protocolos as $protocolo)
        <div class="col-md-4 mb-5">
            <div class="card card-user border-bottom-primary" >
                <div  class="card-body" title="{{$protocolo->titulo}}">
                    <div class="row no-gutters align-items-center mt-2">
                        <div class="col mr-2">
                            <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                            <div class="text-md text-primary mb-1">Clave registro: 
                                <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                            </div>
                            <div class="text-md text-primary mb-1">Linea: 
                                <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                            </div>
                            <div class="text-md  text-primary mb-1">Fecha inicio: 
                                <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                            </div>
                            <div class="text-md  text-primary mb-1">Fecha termino: 
                                <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                            </div>
                            <div class="text-md  text-primary mb-1">Resumen: 
                                <span class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                            </div>
                        </div>
                    </div>       
                </div>

                <div class="card-footer">
                    <div class="justify-content-end row">
                        <!--Botones-->
                        <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}" class="btn btn-success" ><i class="material-icons" title="Actividades"><i class="fas fa-clipboard"></i></i></a>
                        <a href="{{ asset('storage/files/'.$protocolo->archivo_pdf)}}" class="btn btn-info mx-1" ><i class="material-icons" title="Ver PDF"><i class="fas fa-file-pdf"></i></i></a>
                        @if($protocolo->asignacionEvaluacion == null || $protocolo->asignacionEvaluacion->evaluacion == null)
                            <a href="#" data-toggle = "modal" data-target = "#modal-edit2{{$protocolo->id_protocolo}}" title="Editar" class="btn btn-warning mx-1"><i class="material-icons"><i class="fas fa-edit"></i></i></a>
                            @include("investigacion.protocolos.edit")
                            <form action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}" method="POST" class="eliminar-protocolo">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Eliminar " class="btn btn-danger mx-1"><i class="fas fa-trash"></i></button>
                            </form>
                        @endif
                    </div>
                </div>                                          
            </div>
        </div>
    @endforeach
</div>

@include("investigacion.protocolos.create") 

@if($errors->any() && old("id_protocolo"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-edit-{{old("id_protocolo")}}')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-protocolo')).show();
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

<script type="text/javascript">
    $('.eliminar-protocolo').submit(function(e){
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

@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>

<script type="text/javascript">
    $('.eliminar-protocolo').submit(function(e){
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

@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>

<script type="text/javascript">
    $('.eliminar-protocolo').submit(function(e){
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





