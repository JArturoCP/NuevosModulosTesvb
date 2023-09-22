@extends('layouts.template')
@section('content')
    {{ __('¡Bienvenido!') }}
    @if ($hayConvocatoriaAbierta)
        <p>Convocatoria abierta para registro de protocolos del {{ $fechaInicioConvocatoriaAbierta }} al {{ $fechaFinConvocatoriaAbierta }}</p>
    @else
        <p>No hay convocatorias abiertas en este momento.</p>
    @endif
@endsection
