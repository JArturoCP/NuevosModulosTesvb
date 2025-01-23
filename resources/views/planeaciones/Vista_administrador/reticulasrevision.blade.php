@extends('layouts.template')

@section('template_title')
    Carreras
@endsection

@section('content')
    <div class="container py-5">
        <div class="w3-card-4" style="width: 100%;">
            <header class="w3-container" style="background-color: #1a386a;">
                <h1 style="color: white; font-size: 1.75rem;">Carreras para Revisión</h1>
            </header>
            <div class="w3-container">
                <div class="card-body">
                    @if($carreras->isEmpty())
                        <p>No hay carreras disponibles.</p>
                    @else
                        <ul class="list-group">
                            @foreach($carreras as $carrera)
                                <a href="{{ route('reticulas.byCarrera', $carrera->id_carrera) }}"
                                   class="btn" data-toggle="tooltip"
                                   title="Consultar retículas de la carrera {{ $carrera->nombre }}">
                                    <li class="list-group-item list-group-item-action">
                                        <strong>{{ $carrera->nombre }}</strong>
                                    </li>
                                </a>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
