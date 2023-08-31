@extends('layouts.template')

@section('content')
<ul class="nav nav-pills">
    <li class="nav-item">
        <a class="nav-link active" data-toggle="pill" href="#tabAceptados">Protoolos Aceptados</a>
    </li>

    <li class="nav-item">
        <a class="nav-link" data-toggle="pill" href="#tabRechazados">Protocolos Rechazados</a>
    </li>
</ul>


<div class="tab-content">
    <div class="tab-pane container fade" id="tabAceptados">
        @foreach($protocolosAceptados as $protocolo)
            @dd($protocolosAceptados);
            <div class="card">
                <div class="card-body">
                    @include("investigacion.protocolos.protocolosAceptados")
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

