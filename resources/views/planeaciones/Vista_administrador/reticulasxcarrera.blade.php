@extends('layouts.template')

@section('template_title')
    Retículas para {{ $carrera->nombre }}
@endsection

@section('content')
    <div class="container py-5" style="margin-top: -70px;">
    <div class="card shadow">
            <div class="card-header" style="background-color: #1a386a;">
                <h1 class="text-white" style="font-size: 1.75rem; text-align: center;">
                    Retículas para {{ $carrera->nombre }}
                </h1>
            </div>
            <div class="card-body">
                @if($reticulas->isEmpty())
                    <div class="alert alert-warning text-center">
                        <p>No hay retículas disponibles para esta carrera.</p>
                    </div>
                @else
                    <div class="row">
                        @foreach($reticulas as $reticula)
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-body d-flex flex-column justify-content-between">
                                        <h5 class="card-title text-center font-weight-bold text-primary">
                                            Retícula {{ $reticula->clave }}
                                        </h5>
                                        <a href="{{ route('reticulas.detalle', $reticula->id_reticula) }}"
                                           class="btn btn-primary btn-block mt-3">
                                            Ver Detalles
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
