@extends('layouts.template')
@section('content')
    <div class="card-body">
        {{--@if(count(Auth::user()->registroProtocoloPendiente) != 0)--}}
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="alert-heading">Completa el registro de tus protocolos!</h4>
            <p>Los protocolos requiren de tu atención completa el registro en el apartado de <strong>Protocolos</strong>.</p>
            <hr>
           {{-- @foreach(Auth::user()->registroProtocoloPendiente as $protocolo)

                <p class="mb-0">El protocolo <strong>{{$protocolo['protocolo'] }}</strong> tiene pendiente por capturar: </p>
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
