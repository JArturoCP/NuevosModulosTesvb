@extends('layouts.template')

@section('content')
    <style>
        .custom-badge {
            background-color: #43a1d2;
            color: white;
            border-radius: 12px;
            padding: 5px 10px;
            display: flex;
            align-items: center;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 0;
        }

        .custom-badge i {
            margin-right: 5px;
        }

        .custom-badge .text {
            display: flex;
            flex-direction: column;
        }

        .custom-badge .name {
            font-weight: bold;
        }

        .breadcrumb {
            background-color: #f5f5f5;
            padding: 8px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: ">";
            margin: 0 5px;
        }

        .breadcrumb-item a {
            color: #0275d8;
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: #333;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        .w3-container {
            padding: 16px;
        }

        .badge-planeacion {
            font-size: .9rem;
            padding: 8px 10px;
            border-radius: 8px;
            display: inline-block;
        }

        .comentario-preview {
            max-width: 420px;
            white-space: normal;
            word-break: break-word;
        }

        .acciones-docente {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-accion-planeacion {
            border-radius: 8px;
            padding: 6px 12px;
        }

        .historial-docente-card {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 8px;
        }

        .historial-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }

        .historial-item:last-child {
            border-bottom: none;
        }
    </style>

    @php
        $estadosPlaneacion = [
            0 => [
                'texto' => 'No enviada',
                'clase' => 'badge-secondary',
                'icono' => 'fas fa-minus-circle',
            ],
            1 => [
                'texto' => 'Enviada / pendiente',
                'clase' => 'badge-warning',
                'icono' => 'fas fa-clock',
            ],
            2 => [
                'texto' => 'Aceptada',
                'clase' => 'badge-success',
                'icono' => 'fas fa-check-circle',
            ],
            3 => [
                'texto' => 'En corrección',
                'clase' => 'badge-info',
                'icono' => 'fas fa-edit',
            ],
            4 => [
                'texto' => 'Rechazada',
                'clase' => 'badge-danger',
                'icono' => 'fas fa-times-circle',
            ],
        ];

        $historialValidaciones = $historialValidaciones ?? collect();
    @endphp

    <div class="w3-card-4" style="max-width: 1000rem;">

        @if(isset($vista_docente) && count($vista_docente) > 0)
            <div class="d-flex justify-content-end align-items-center mb-2">
                <div class="custom-badge">
                    <i class="fas fa-user-tie"></i>
                    <div class="text">
                        <div class="name">{{ $vista_docente[0]->nombre }}</div>
                        <div class="small">{{ $vista_docente[0]->periodo }}</div>
                    </div>
                </div>
            </div>
        @endif

        <div class="w3-card-4" style="max-width: 1000rem;">
            <header class="w3-container" style="background-color: #1a386a">
                <h1 style="color: white; font-size: 1.75rem;">
                    Asignaturas del Programas De Estudios
                </h1>
            </header>

            <div class="w3-container">
                <nav aria-label="breadcrumb" style="margin-top: 20px;">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="/vista_docentes">Programas de Estudio.</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Asignaturas del Programas De Estudios
                        </li>
                    </ol>
                </nav>

                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr>
                            <th scope="col">Materias</th>
                            <th scope="col">Grupo</th>
                            <th scope="col" style="text-align:center;">Estado</th>
                            <th scope="col">Comentarios</th>
                            <th scope="col">Acciones</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($materias_docente as $materias)
                            @php
                                $idEncabezado = (int) ($materias->id_encabezado ?? 0);

                                $estadoActual = (int) ($materias->id_estado ?? 0);

                                $estadoInfo = $estadosPlaneacion[$estadoActual] ?? [
                                    'texto' => 'Sin estado',
                                    'clase' => 'badge-secondary',
                                    'icono' => 'fas fa-question-circle',
                                ];

                                $historialMateria = $idEncabezado
                                    ? ($historialValidaciones->get($idEncabezado, collect()))
                                    : collect();

                                $ultimoMovimiento = $historialMateria->first();

                                $ultimoComentario = $materias->ultimo_comentario
                                    ?? optional($ultimoMovimiento)->comentario
                                    ?? $materias->comentario
                                    ?? null;

                                $fechaUltimoComentario = $materias->fecha_ultimo_comentario
                                    ?? optional($ultimoMovimiento)->created_at
                                    ?? null;
                            @endphp

                            <tr>
                                <td>{{ $materias->materia }}</td>

                                <td>{{ $materias->grupo }}</td>

                                <td style="text-align:center;">
                                    <span class="badge badge-planeacion {{ $estadoInfo['clase'] }}">
                                        <i class="{{ $estadoInfo['icono'] }}"></i>
                                        {{ $estadoInfo['texto'] }}
                                    </span>
                                </td>

                                <td>
                                    @if(!empty($ultimoComentario))
                                        <div class="comentario-preview">
                                            {{ \Illuminate\Support\Str::limit($ultimoComentario, 120) }}
                                        </div>

                                        @if($fechaUltimoComentario)
                                            <small class="text-muted">
                                                Última actualización:
                                                {{ \Carbon\Carbon::parse($fechaUltimoComentario)->format('d/m/Y H:i') }}
                                            </small>
                                        @endif

                                        <br>

                                        <button type="button"
                                                class="btn btn-link btn-sm p-0"
                                                data-toggle="collapse"
                                                data-target="#historialDocente{{ $idEncabezado }}">
                                            Ver historial
                                        </button>
                                    @else
                                        <span class="text-muted">
                                            Sin comentarios
                                        </span>

                                        @if($historialMateria->isNotEmpty())
                                            <br>
                                            <button type="button"
                                                    class="btn btn-link btn-sm p-0"
                                                    data-toggle="collapse"
                                                    data-target="#historialDocente{{ $idEncabezado }}">
                                                Ver historial
                                            </button>
                                        @endif
                                    @endif
                                </td>

                                <td>
                                    <div class="acciones-docente">
                                        @if($estadoActual === 1)
                                            <span class="text-warning">
                                                <i class="fas fa-clock"></i>
                                                En revisión
                                            </span>
                                        @elseif($estadoActual === 2)
                                            <span class="text-success">
                                                <i class="fas fa-check-circle"></i>
                                                Planeación aceptada
                                            </span>
                                        @elseif($estadoActual === 3)
                                            <span class="text-info">
                                                <i class="fas fa-edit"></i>
                                                Requiere corrección
                                            </span>
                                        @elseif($estadoActual === 4)
                                            <span class="text-danger">
                                                <i class="fas fa-times-circle"></i>
                                                Planeación rechazada
                                            </span>
                                        @else
                                            <span class="text-muted">
                                                <i class="fas fa-minus-circle"></i>
                                                No enviada
                                            </span>
                                        @endif

                                        <a class="btn btn-primary btn-sm btn-accion-planeacion"
                                           data-toggle="tooltip"
                                           title="Gestionar Planeación de {{ $materias->materia }}"
                                           href="{{ url('get_temario', [$materias->id_temario, $materias->grupo, $materias->id_encabezado]) }}">
                                            <i class="fas fa-external-link-alt"></i>
                                            Abrir
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            @if($idEncabezado)
                                <tr>
                                    <td colspan="5" style="border-top:none; padding-top:0;">
                                        <div id="historialDocente{{ $idEncabezado }}"
                                             class="collapse">

                                            <div class="historial-docente-card">
                                                <h5 style="margin-bottom: 15px;">
                                                    Historial de validación y comentarios
                                                </h5>

                                                @forelse($historialMateria as $validacion)
                                                    @php
                                                        $estadoAnteriorTexto = $estadosPlaneacion[(int) $validacion->estado_anterior]['texto']
                                                            ?? 'Sin estado';

                                                        $estadoNuevoTexto = $estadosPlaneacion[(int) $validacion->estado_nuevo]['texto']
                                                            ?? 'Sin estado';

                                                        $estadoNuevoClase = $estadosPlaneacion[(int) $validacion->estado_nuevo]['clase']
                                                            ?? 'badge-secondary';

                                                        $estadoNuevoIcono = $estadosPlaneacion[(int) $validacion->estado_nuevo]['icono']
                                                            ?? 'fas fa-question-circle';
                                                    @endphp

                                                    <div class="historial-item">
                                                        <strong>
                                                            {{ $estadoAnteriorTexto }}
                                                            →
                                                            <span class="badge {{ $estadoNuevoClase }}">
                                                                <i class="{{ $estadoNuevoIcono }}"></i>
                                                                {{ $estadoNuevoTexto }}
                                                            </span>
                                                        </strong>

                                                        <br>

                                                        <small class="text-muted">
                                                            {{ optional($validacion->created_at)->format('d/m/Y H:i') }}
                                                        </small>

                                                        @if(!empty($validacion->comentario))
                                                            <p style="margin-top:8px; margin-bottom:0;">
                                                                {{ $validacion->comentario }}
                                                            </p>
                                                        @else
                                                            <p style="margin-top:8px; margin-bottom:0;" class="text-muted">
                                                                Sin comentarios.
                                                            </p>
                                                        @endif
                                                    </div>
                                                @empty
                                                    <p class="text-muted" style="margin-bottom:0;">
                                                        Aún no hay comentarios registrados para esta planeación.
                                                    </p>
                                                @endforelse
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No hay materias disponibles para este programa de estudios.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
