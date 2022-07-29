@extends('layouts.template')

@section('template_title')
    Actividades
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" > 
@endsection

@section('content')
@if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2))
    <div class="col-sm-12 col-md-12 text-right mb-2">
        <button type="button"  data-toggle="modal" data-target="#modal-actividad" class="btn btn-primary btn-rounded btn-icon">
            <i class="fas fa-plus-circle"></i> Agregar
        </button>
    </div> 
@endif

<div class="row content-wrapper"> 
    @foreach ($actividades_por_mes as $mes)
        <div class="p-1 col-md-4">
            <div class="card col-lg-12 card-user border-bottom-primary" >
                <div  class="card-body" title="{{$mes['mes']}}">
                    <div class="text-xs font-weight-bold text-gray-800 text-uppercase mb-1">Mes
                    </div>
                    <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                            <div class="h4 mb-0 mr-3 text-primary">{{$mes['mes']}}</div>
                        </div>
                    </div>
                    <div class="text-md  text-primary my-1">Numero de actividades:
                        <span class="text-md mb-0 mr-3  text-secondary">{{$mes['numero_actividades']}}</span>
                    </div>
                    <div class="text-md  text-primary my-1">Monto total solicitado:
                        <span class="text-md mb-0 mr-3  text-secondary">$ {{$mes['monto_total_solicitado']}}</span>
                    </div>
                </div>
                    <div class="justify-content-end row m-2">
                        @if(count($mes['actividades']) == 0)
                            <button type="button"  data-toggle="modal" data-target="#modal-actividad" class="btn btn-warning btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i> Agregar actividades
                            </button>
                        @else
                            <button type="button"  data-toggle="modal" title="Actividades" data-toggle="modal" data-target="#modal-actividades-{{$mes['mes']}}" class="btn btn-primary btn-rounded btn-icon">
                                <i class="fas fa-clipboard text-light"></i> Actividades
                            </button>
                            @include("investigacion.actividades.modal-actividades")
                        @endif
                    </div>
            </div>
        </div>
    @endforeach
</div>

@include("investigacion.actividades.create")

@if($errors->any() && old("id_actividad"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-actividades-{{old("mes")}}')).show();
            new bootstrap.Modal(document.getElementById('modal-edit{{old("id_actividad")}}')).show();
        </script>
    @endpush
@elseif($errors->any())
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-actividad')).show();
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

