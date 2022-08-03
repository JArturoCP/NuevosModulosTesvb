@extends('layouts.template')

@section('template_title')
    Comite investigación
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection

@section('content')
<div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" data-target="#modal-comite" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div> 

<div class="row"> 
    @foreach ($comite_investigacion as $investigador)
        <div class="col-xl-4 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                <div class="row justify-content-end">
                    <div class="mx-1">
                        <form action="{{route('investigacion-jd-comite.destroy', $investigador->id_investigador )}}" method="POST" class="eliminar-comite">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                        
                    </div>  
                    <div class="row no-gutters align-items-center mt-2">
                        <div class="col mr-2">
                            <div class="text-md  text-primary mb-1">Nombre: 
                                <span class="text-md mb-0 mr-3  text-secondary">{{$investigador->user->informacionPersonal->nombre ?? 'w'}}</span>
                            </div>
                            <div class="text-md  text-primary mb-1">Carrera:
                                <span class="text-md mb-0 mr-3  text-secondary">{{$investigador->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre}}</span>
                            </div>
                            <div class="text-md text-primary mb-1">Periodo: 
                                <span class="text-md mb-0 mr-3 text-secondary">{{$investigador->periodo->periodo}}</span>
                            </div>
                        </div>
                    </div>       
                </div>
            </div>
        </div>
    @endforeach
</div>

@include("investigacion.comite.create")

@if($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-comite')).show();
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
    $('.eliminar-comite').submit(function(e){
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

