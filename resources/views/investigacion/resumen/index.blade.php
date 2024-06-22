@extends('layouts.template')

@section('content')
    <form method="GET" action="" enctype="multipart/form-data" id="buscar_convocatoria">
        <div class="row mt-2 mb-3">
                <div class="col-6">
                    <select class="form-control" name="convocatorias" aria-labelledby="dropdownMenuButton">
                        <option value="" selected>Seleccionar todas las convocatorias</option>
                        @foreach($convocatorias as $convocatoria)
                            <option class="dropdown-item" value="{{$convocatoria->id_convocatoria}}">({{$convocatoria->fecha_inicio}} - {{$convocatoria->fecha_fin}}) {{$convocatoria->observaciones}}</option>
                        @endforeach
                    </select>
                    {{--Salvar la flora, solo tiene un protocoo en estado 5, y con esa convocatoria--}}
                </div>
                <div class="col-6">
                    <button type="submit" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                        </svg>
                    </button>
                </div>
        </div>
    </form>

<ul class="nav nav-pills">
    <li class="nav-item">
        <a class="nav-link {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==5?"active":""):"active"}}" data-toggle="pill" href="#tabAceptados">Protocolos Aceptados</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==6?"active":""):""}}" data-toggle="pill" href="#tabRechazados">Protocolos Rechazados</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==7?"active":""):""}}" data-toggle="pill" href="#tabAceptadosconCambios">Protocolos Aceptados con Cambios</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==15?"active":""):""}}" data-toggle="pill" href="#tabSolicitudVigencia">Solicitud de Extensión Vigencia</a>
    </li>
</ul>
<div class="tab-content">
    {{--ACEPTADOS--}}
    <div class="tab-pane container {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==5?"active":"fade"):"active"}}" id="tabAceptados">
        <div  class="row content-wrapper">
            @include("investigacion.resumen.resumenAceptados")
        </div>
    </div>

    {{--RECHAZADOS--}}
    <div class="tab-pane container {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==6?"active":"fade"):"fade"}}" id="tabRechazados">
        <div class="row content-wrapper">
            @include("investigacion.resumen.resumenRechazados")
        </div>
    </div>

    {{--ACEPTADOS CON CAMBIOS--}}
    <div class="tab-pane container {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==7?"active":"fade"):"fade"}}" id="tabAceptadosconCambios">
        <div  class="row content-wrapper">
            @include("investigacion.resumen.resumenAceptadosconCambios")
        </div>
    </div>

    {{--SOLICITUD DE EXTENSIÓN DE VIGENCIA--}}
    <div class="tab-pane container {{Session::has("tipo_protocolo")?(Session::get("tipo_protocolo")==15?"active":"fade"):"fade"}}" id="tabSolicitudVigencia">
        <div  class="row content-wrapper">
            @include("investigacion.resumen.resumenSolicitudExtVig")
        </div>
    </div>
</div>
@endsection

