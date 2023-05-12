@extends('layouts.template')
@section('content')
    <div class="card-body">
        {{--@if(count(Auth::user()->registroProtocoloPendiente) != 0)--}}
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="alert-heading">Completa el Registro de Tus Protocolos!</h4>
            <p>Los Protocolos Requiren de Tu Atención Completa el Registro en el Apartado de <strong>Protocolos</strong>.</p>
            <hr>
           {{-- @foreach(Auth::user()->registroProtocoloPendiente as $protocolo)

                <p class="mb-0">El Protocolo <strong>{{$protocolo['protocolo'] }}</strong> Tiene Pendiente Por Capturar: </p>
                <ul>
                    @isset( $protocolo['investigadores'])
                        <li>{{$protocolo['investigadores'] }}</li>
                    @endisset
                    @isset( $protocolo['documento'])
                        <li>{{$protocolo['documento'] }}</li>
                    @endisset
                    @isset( $protocolo['productos'])
                        <li>{{$protocolo['productos'] }}</li>
                    @endisset
                    @isset( $protocolo['actividades'])
                        <li>{{$protocolo['actividades'] }}</li>
                    @endisset

                </ul>
            @endforeach--}}
        </div>
        {{--@endif--}}
    </div>
@endsection
