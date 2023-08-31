@extends('layouts.template')

@section('content')
<ul class="nav nav-pills">
    <li class="nav-item">
        <a class="nav-link active" data-toggle="pill" href="#tabAceptados">Protocolos Aceptados</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-toggle="pill" href="#tabRechazados">Protocolos Rechazados</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-toggle="pill" href="#tabAceptadosconCambios">Protocolos Aceptados con Cambios</a>
    </li>
</ul>
<div class="tab-content">
    <div class="tab-pane container active" id="tabAceptados">
        <div  class="row content-wrapper">
        @foreach($protocolosAceptados as $protocolo)
                @include("investigacion.resumen.resumenAceptados")
        @endforeach

        </div>
    </div>

    <div class="tab-pane container fade" id="tabRechazados">
        <div  class="row content-wrapper">
        @foreach($protocolosRechazados as $protocolo)
                @include("investigacion.resumen.resumenRechazados")
        @endforeach
        </div>
    </div>

    <div class="tab-pane container fade" id="tabAceptadosconCambios">
        <div  class="row content-wrapper">
        @foreach($protocolosAceptadosconCambios as $protocolo)
                @include("investigacion.resumen.resumenAceptadosconCambios")
        @endforeach
        </div>
    </div>
</div>


{{--Aceptados--}}

@endsection

