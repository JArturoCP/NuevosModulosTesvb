
@extends('layouts.template')

@section('template_title')
    Actividades
@endsection

@section('content')



@if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('comite'))
{{--@if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2))
<div class="col-sm-12 col-md-12 text-right mb-2">
    <button type="button"  data-toggle="modal" data-target="#modal-actividad" class="btn btn-primary btn-rounded btn-icon">
        <i class="fas fa-plus-circle"></i> Agregar
    </button>
</div>
@endif --}}
@php $count_act = 0;
    foreach ($actividades_por_mes as $mes)
        if($mes['numero_actividades']>0)
            $count_act++;
@endphp

<div class="col-sm-12 col-md-12 text-right mb-2">
        <a target="_blank" href="{{ route('investigacion-g-pdf.protocolo', $protocolo->id_protocolo) }}" class="btn {{$count_act==0 ? 'btn-danger':($count_act==(count($actividades_por_mes))?'btn-success':'btn-warning')}} position-relative {{$count_act!=count($actividades_por_mes)?'disabled':''}}" >
            <i class="material-icons" title="Imprimir PDF">Exportar en PDF  <i class="far fa-file-pdf"></i></i>
        </a>
</div>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{Str::contains($_SERVER['HTTP_REFERER'],"investigacion-g-protocolo")?url("investigacion-g-protocolo"):url("investigacion-g-protocolo")}}">Protocolos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Actividades</li>
    </ol>
</nav>

<div class="row content-wrapper">

@foreach ($actividades_por_mes as $mes)

    <div class="p-1 col-md-4">
        @if($protocolo->f_fin < $mes['f_inicio'])
            <div class="card col-lg-12 card-user border-bottom-success"> {{--succes--}}
        @else
            <div class="card col-lg-12 card-user border-bottom-primary">
        @endif
                <div  class="card-body" title="{{$mes['mes']}}">
                <div class="text-xs font-weight-bold text-gray-800 text-uppercase mb-1">Mes
                </div>
                <div class="row no-gutters align-items-center">
                    <div class="col-auto">
                        <div class="h4 mb-0 mr-3 text-primary">{{$mes['mes']}}</div>
                    </div>
                </div>
                <div class="text-md  text-primary my-1">Numero de Actividades:
                    <span class="text-md mb-0 mr-3  text-secondary">{{$mes['numero_actividades']}}</span>
                    <i class="fas fa-bookmark text-light">
                        @if(count($mes['actividades']) == 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">Sin actividades!</span>
                        @endif
                    </i>
                </div>
                <div class="text-md  text-primary my-1">Monto Total Solicitado:
                    <span class="text-md mb-0 mr-3  text-secondary">$ {{$mes['monto_total_solicitado']}}</span>
                </div>
            </div>
            @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                @php
                    $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                @endphp
                @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                    <div class="justify-content-end row m-2">
                        <div class="d-flex">
                            <button type="button" data-toggle="modal" data-target="#modal-actividad-{{$mes['mes']}}" class="btn btn-warning btn-rounded btn-icon mr-2">
                                <i class="fas fa-plus-circle"></i> Agregar Actividades
                            </button>
                            @if(count($mes['actividades']) > 0)
                                <button type="button" data-toggle="modal" title="Actividades" data-target="#modal-actividades-{{$mes['mes']}}" class="btn btn-primary btn-rounded btn-icon">
                                    <i class="fas fa-clipboard text-light"></i> Actividades
                                </button>
                                @include("investigacion.actividades.modal-actividades")
                            @endif
                        </div>
                    </div>
                @endif
            @endif
            @if($protocolo->asignacionEvaluacion == null)
                <div class="justify-content-end row m-2">
                    @php $statusEdit=$protocolo->estado==1||$protocolo->estado==8?true:( $protocolo->estado == 14 && $mes["f_inicio"] > $protocolo->f_fin?true:false) @endphp

                    @if($statusEdit)
                    <button type="button"  data-toggle="modal" data-target="#modal-actividad-{{$mes['mes']}}" class="btn btn-warning btn-rounded btn-icon mr-5">
                        <i class="fas fa-plus-circle"></i> Agregar Actividades
                    </button>
                    @endif
                    @if(count($mes['actividades']) > 0)
                        <button type="button"  data-toggle="modal" title="Actividades"  data-target="#modal-actividades-{{$mes['mes']}}" class="btn btn-primary btn-rounded btn-icon">
                            <i class="fas fa-clipboard text-light"></i> Actividades
                        </button>
                        @include("investigacion.actividades.modal-actividades")
                    @endif
                </div>
            @endif

        </div>
    </div>
    @include("investigacion.actividades.create")
@endforeach
</div>


    @if($errors->any())
        @push("scripts")
            <script type="text/javascript">
                @if(old("mode")=="create")
                    new bootstrap.Modal(document.getElementById('modal-actividad-{{old("mes_modal")}}')).show();
                @elseif(old("id_actividad"))
                    new bootstrap.Modal(document.getElementById('modal-actividades-{{old("mes")}}')).show();
                    new bootstrap.Modal(document.getElementById('modal-edit{{old("id_actividad")}}')).show();
                @endif
            </script>
        @endpush
        {{--
        @elseif($errors->any() && old("id_actividad"))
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
        @endpush--}}}
    @endif
@else
<div class="alert alert-danger">Usted no tiene acceso a esta pagina</div>
@endif

    @endsection

@push('scripts')
    <script src="{{asset("js/autocomplete.js")}}"></script>


    <script type="text/javascript">
        console.log('Okey');
        var datasrc = [
                @foreach($actividades_lista as $actividad)
            {label: '{{$actividad->descripcion}}', value: '{{$actividad->descripcion}}'},
            @endforeach
        ]
        @foreach ($actividades_por_mes as $mes)

        const ac1{{$mes["codigo"]}} = new Autocomplete(document.getElementById('autocomplete{{$mes["codigo"]}}'), {
            data: datasrc
        });
        @endforeach
        $('.eliminar-actividad').submit(function(e){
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

