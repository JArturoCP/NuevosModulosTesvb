@extends('layouts.template')
@section('template_title')
    Materias por Retícula
@endsection
@section('content')
    <div class="container py-5">
        <div class="w3-card-4" style="width: 100%;">
            <header class="w3-container" style="background-color: #1a386a;">
                <h1 style="color: white; font-size: 1.75rem;">Materias para la Retícula</h1>
            </header>
            <div class="w3-container">
                @if($materiasAgrupadas->isEmpty())
                    <p>No hay materias disponibles para esta retícula.</p>
                @else
                    <div class="card-body">
                        <div class="container-fluid py-5">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                @foreach($materiasAgrupadas as $semestre => $materias)
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                id="tab-{{ Str::slug($semestre) }}"
                                                data-bs-toggle="tab"
                                                data-bs-target="#content-{{ Str::slug($semestre) }}"
                                                type="button"
                                                role="tab"
                                                aria-controls="content-{{ Str::slug($semestre) }}"
                                                aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                            {{ $semestre }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Tab content -->
                            <div class="tab-content">
                                @foreach($materiasAgrupadas as $semestre => $materias)
                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                         id="content-{{ Str::slug($semestre) }}"
                                         role="tabpanel"
                                         aria-labelledby="tab-{{ Str::slug($semestre) }}">
                                        <div class="container px-4 py-5" id="hanging-icons">
                                            <div class="my-3 p-3 bg-body rounded shadow-sm" style="background-color: white;">
                                                <table class="table">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Materia</th>
                                                        <th scope="col">Grupo</th>
                                                        <th scope="col" style="text-align: center">Acciones</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>

                                                    @foreach($materias as $materia)
                                                        <tr>
                                                            <td>{{ $materia->nombre }}</td>
                                                            <td>{{ $materia->descripcion }}</td>
                                                            <td style="text-align: center;">
                                                                <a class="btn btn-primary"
                                                                   href="{{ route('plan-temarios.admin', $materia->id_materia) }}"
                                                                   data-toggle="tooltip"
                                                                   title="Gestionar Planeación de {{ $materia->nombre }}">
                                                                    <i class="fas fa-external-link-alt"></i> Plan de Estudios
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
