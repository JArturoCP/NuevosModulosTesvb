@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('css')
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection 

@section('content')


<div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">

                <span id="card_title">
                    {{ __('Listado de Informes') }}
                </span>

                <button type="button" title="Agragar nuevo" data-toggle="modal" data-target="#modal-create-informe" class="btn btn-success btn-rounded btn-icon mr-3" class="p-3 border bg-light">
                    <i class="fas fa-plus-circle"></i>
                    Agregar informe
                </button>
            </div>
        </div>

    <div class="card-body">

        @include('investigacion.informes.create')
        
        <div class="row">

            @if (count($informes)==null)
            <div class="card col-12 mb-4 py-3 border-bottom-primary">
                <div class="card-body text-center">
                    No hay informes por mostrar
                </div>
            </div>
            @endif
        
            @foreach($informes as $informe)
            
                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            {{ $informe->fecha_inicio->formatLocalized('%B') }} - {{ $informe->fecha_fin->formatLocalized('%B') }}
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{$informe->descripcion}}</div>
                                        <div class="card-body" >
                                            <b>Fecha inicio</b><p>{{ucwords($informe->fecha_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                            <b>Fecha fin</b><p>{{ucwords($informe->fecha_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                        </div>   
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                                <div class="row float-right">
                                    @if(count($informe->informesProtocolos)==0)
                                        <form action="{{route('investigacion-jd-informe.destroy', $informe->id_informe )}}" method="POST" class="eliminar-informe">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger float-right  mr-2" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                        </form>  
                                    @else
                                        <form class="eliminar-restringido">
                                            <button type="submit"  class="btn btn-danger float-right  mb-3 mr-2" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                        </form>  
                                    @endif
                                    <a class="btn btn-primary mb-3 mr-2" data-toggle="modal" data-target="#modal-edit-informe{{$informe->id_informe}}">
                                        <span class="text ">Editar</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include("investigacion.informes.edit")
            @endforeach
        
        </div>
    </div>
</div>


@if($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-create-informe')).show();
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

    $('.eliminar-informe').submit(function(e){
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

    $('.eliminar-restringido').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: 'El informe no puede ser eliminado debido a que ya cuenta con documentos relacionados',
            icon: 'warning',
            showCancelButton: false,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
    
</script>
@endsection