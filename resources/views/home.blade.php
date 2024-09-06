@extends('layouts.template')
@section('content')
    <div class="container mt-5">
        <div class="jumbotron text-center shadow-lg p-5 rounded">
            <h1 class="display-4">{{ __('¡Bienvenido!') }}</h1>
           {{-- @can('Investigacion Ver Catalogo Investigaciones')
            @if ($hayConvocatoriaAbierta)
                <p class="lead mt-4">
                    <span class="badge badge-success p-2">Convocatoria Abierta</span>
                </p>
                <p class="mt-3">
                    Registro de protocolos del <strong>{{ $fechaInicioConvocatoriaAbierta }}</strong> al
                    <strong>{{ $fechaFinConvocatoriaAbierta }}</strong>
                </p>
            @else
                <p class="lead mt-4">
                    <span class="badge badge-danger p-2">Sin Convocatoria</span>
                </p>
                <p class="mt-3">No hay convocatorias abiertas en este momento.</p>
            @endif
        </div>
        @endcan--}}
    </div>
    @if(session('alert'))
        <div class="alert alert-warning">
            {{ session('alert') }}
        </div>
    @endif

@endsection
