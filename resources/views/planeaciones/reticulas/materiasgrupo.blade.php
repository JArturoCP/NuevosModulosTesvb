@extends('layouts.template')

@section('template_title')
    Retículas
@endsection

@section('content')
    <style>
        .modal-planeacion .modal-dialog {
            max-width: 720px;
        }

        .modal-planeacion .modal-title {
            font-size: 1.15rem !important;
            line-height: 1.3;
            white-space: normal;
            word-break: break-word;
            margin-right: 15px;
        }

        .modal-planeacion .modal-header {
            align-items: flex-start;
        }

        .modal-planeacion .modal-body {
            overflow-wrap: break-word;
            word-break: normal;
        }

        .modal-planeacion textarea {
            min-height: 140px;
            resize: vertical;
        }

        .modal-planeacion .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .acciones-planeacion {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        @media (max-width: 576px) {
            .modal-planeacion .modal-dialog {
                margin: 10px;
            }

            .modal-planeacion .modal-footer button {
                width: 100%;
            }

            .acciones-planeacion .btn,
            .acciones-planeacion form {
                width: 100%;
            }

            .acciones-planeacion form .btn {
                width: 100%;
            }
        }
    </style>

    @php
        $materiasRevision = isset($materiasConEstado) && $materiasConEstado->count() > 0
            ? $materiasConEstado
            : $materias;

        $estadosPlaneacion = [
            1 => [
                'texto' => 'Enviada / pendiente',
                'clase' => 'badge badge-warning',
            ],
            2 => [
                'texto' => 'Aceptada',
                'clase' => 'badge badge-success',
            ],
            3 => [
                'texto' => 'En corrección',
                'clase' => 'badge badge-info',
            ],
            4 => [
                'texto' => 'Rechazada',
                'clase' => 'badge badge-danger',
            ],
        ];
    @endphp

    <div class="w3-container">
        <div class="w3-card-4" style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <h1 style="color:white;font-size: 1.75rem;">Asignaturas Disponibles</h1>
            </header>

            <div class="w3-container">
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="container-fluid py-5">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            @foreach($materiasRevision as $descripcion => $materiaGroup)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                            id="semestre-{{ $loop->index }}-tab"
                                            data-toggle="tab"
                                            data-target="#semestre-{{ $loop->index }}"
                                            type="button"
                                            role="tab"
                                            aria-controls="semestre-{{ $loop->index }}"
                                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                            title="Semestre {{ $descripcion }}">
                                        {{ $descripcion }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">
                            @foreach($materiasRevision as $descripcion => $materiaGroup)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                     id="semestre-{{ $loop->index }}"
                                     role="tabpanel"
                                     aria-labelledby="semestre-{{ $loop->index }}-tab">

                                    <div class="container px-4 py-5" id="hanging-icons">
                                        <div class="my-3 p-3 bg-body rounded shadow-sm" style="background-color: white">
                                            <table class="table table-bordered table-hover">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Materia</th>
                                                    <th scope="col">Grupo</th>
                                                    <th scope="col">Docente / Periodo</th>
                                                    <th scope="col" style="text-align: center;">Estado</th>
                                                    <th scope="col" style="text-align: center;">Acciones</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @foreach($materiaGroup as $mat)
                                                    @php
                                                        $idEncabezado = $mat->id_plan_encabezado
                                                            ?? $mat->id_encabezado
                                                            ?? null;

                                                        $estadoActual = (int) ($mat->id_estado ?? 1);

                                                        $estadoInfo = $estadosPlaneacion[$estadoActual] ?? [
                                                            'texto' => 'Sin estado',
                                                            'clase' => 'badge badge-secondary',
                                                        ];

                                                        $historialMateria = $idEncabezado
                                                            ? ($historialValidaciones->get($idEncabezado, collect()))
                                                            : collect();

                                                        $nombreDocente = $mat->docente
                                                            ?? $mat->nombre_docente
                                                            ?? $mat->nombre_personal
                                                            ?? $mat->profesor
                                                            ?? $mat->nombre_profesor
                                                            ?? 'Docente no disponible';

                                                        $periodoTexto = $periodoActual->periodo
                                                            ?? $periodoActual->descripcion
                                                            ?? 'Periodo no definido';

                                                        $colorButtonPdf = $historialMateria->isNotEmpty()
                                                            ? 'btn-danger'
                                                            : 'btn-primary';
                                                    @endphp

                                                    <tr>
                                                        <td>{{ $mat->materia }}</td>

                                                        <td>{{ $mat->grupo }}</td>

                                                        <td>
                                                            <strong>{{ $nombreDocente }}</strong>
                                                            <br>
                                                            <small class="text-muted">
                                                                Periodo: {{ $periodoTexto }}
                                                            </small>
                                                        </td>

                                                        <td style="text-align: center;">
                                                            <span class="{{ $estadoInfo['clase'] }}" style="font-size: 90%;">
                                                                {{ $estadoInfo['texto'] }}
                                                            </span>
                                                        </td>

                                                        <td style="text-align: center;">
                                                            <div class="acciones-planeacion"
                                                                 role="group"
                                                                 aria-label="Botones de acción">

                                                                {{-- Ver PDF --}}
                                                                @if(in_array($estadoActual, [1, 2, 3, 4]) && $idEncabezado)
                                                                    <form action="{{ route('generatePdf', ['id_materia' => 1953, 'grupoID' => $mat->id_encabezado]) }}"
                                                                          method="GET"
                                                                          target="_blank"
                                                                          style="display: inline;">
                                                                        @csrf

                                                                        <input type="hidden" name="id_encabezado" value="{{ $idEncabezado }}">

                                                                        <button class="btn {{ $colorButtonPdf }} btn-sm"
                                                                                type="submit"
                                                                                data-toggle="tooltip"
                                                                                title="Ver planeación de {{ $mat->materia }}"
                                                                                style="border-radius: 8px; padding: 8px 16px;">
                                                                            <i class="fas fa-external-link-alt"></i>
                                                                            Ver PDF
                                                                        </button>
                                                                    </form>
                                                                @endif

                                                                {{-- Aceptar --}}
                                                                @if($idEncabezado && $estadoActual !== 2)
                                                                    <form action="{{ route('planeaciones.cambiar_estado', $idEncabezado) }}"
                                                                          method="POST"
                                                                          style="display: inline;">
                                                                        @csrf

                                                                        <input type="hidden" name="estado" value="2">

                                                                        <button type="submit"
                                                                                class="btn btn-success btn-sm"
                                                                                data-toggle="tooltip"
                                                                                title="Aceptar planeación de {{ $mat->materia }}"
                                                                                style="border-radius: 8px; padding: 8px 16px;">
                                                                            <i class="fas fa-check"></i>
                                                                            Aceptar
                                                                        </button>
                                                                    </form>
                                                                @endif

                                                                {{-- En corrección --}}
                                                                @if($idEncabezado)
                                                                    <button type="button"
                                                                            class="btn btn-warning btn-sm"
                                                                            data-toggle="modal"
                                                                            data-target="#modalCorreccion{{ $idEncabezado }}"
                                                                            title="Enviar a corrección la planeación de {{ $mat->materia }}"
                                                                            style="border-radius: 8px; padding: 8px 16px;">
                                                                        <i class="fas fa-pencil-alt"></i>
                                                                        En corrección
                                                                    </button>
                                                                @endif

                                                                {{-- Rechazar --}}
                                                                @if($idEncabezado)
                                                                    <button type="button"
                                                                            class="btn btn-danger btn-sm"
                                                                            data-toggle="modal"
                                                                            data-target="#modalRechazo{{ $idEncabezado }}"
                                                                            title="Rechazar planeación de {{ $mat->materia }}"
                                                                            style="border-radius: 8px; padding: 8px 16px;">
                                                                        <i class="fas fa-times"></i>
                                                                        Rechazar
                                                                    </button>
                                                                @endif

                                                                {{-- Historial --}}
                                                                @if($idEncabezado)
                                                                    <button type="button"
                                                                            class="btn btn-info btn-sm"
                                                                            data-toggle="collapse"
                                                                            data-target="#historial{{ $idEncabezado }}"
                                                                            title="Ver historial de validación"
                                                                            style="border-radius: 8px; padding: 8px 16px;">
                                                                        <i class="fas fa-history"></i>
                                                                        Historial
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>

                                                    @if($idEncabezado)
                                                        <tr>
                                                            <td colspan="5" style="border-top: none; padding-top: 0;">
                                                                <div id="historial{{ $idEncabezado }}"
                                                                     class="collapse"
                                                                     style="margin-top:10px;">

                                                                    <div class="card card-body">
                                                                        <h5 style="margin-bottom: 15px;">
                                                                            Historial de validación
                                                                        </h5>

                                                                        @forelse($historialMateria as $validacion)
                                                                            @php
                                                                                $estadoAnteriorTexto = $estadosPlaneacion[(int) $validacion->estado_anterior]['texto']
                                                                                    ?? 'Sin estado';

                                                                                $estadoNuevoTexto = $estadosPlaneacion[(int) $validacion->estado_nuevo]['texto']
                                                                                    ?? 'Sin estado';

                                                                                $usuarioValidacion = $validacion->usuario->name
                                                                                    ?? $validacion->usuario->nombre
                                                                                    ?? 'Usuario';
                                                                            @endphp

                                                                            <div style="border-bottom:1px solid #ddd; padding:10px 0;">
                                                                                <strong>
                                                                                    {{ $estadoAnteriorTexto }}
                                                                                    →
                                                                                    {{ $estadoNuevoTexto }}
                                                                                </strong>

                                                                                <br>

                                                                                <small class="text-muted">
                                                                                    {{ optional($validacion->created_at)->format('d/m/Y H:i') }}
                                                                                    —
                                                                                    {{ $usuarioValidacion }}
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
                                                                                Aún no hay movimientos registrados.
                                                                            </p>
                                                                        @endforelse
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                                </tbody>
                                            </table>

                                            {{-- Modales por materia --}}
                                            @foreach($materiaGroup as $mat)
                                                @php
                                                    $idEncabezado = $mat->id_plan_encabezado
                                                        ?? $mat->id_encabezado
                                                        ?? null;
                                                @endphp

                                                @if($idEncabezado)
                                                    {{-- Modal: En corrección --}}
                                                    <div class="modal fade modal-planeacion"
                                                         id="modalCorreccion{{ $idEncabezado }}"
                                                         tabindex="-1"
                                                         role="dialog"
                                                         aria-labelledby="modalCorreccionLabel{{ $idEncabezado }}"
                                                         aria-hidden="true">

                                                        <div class="modal-dialog modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <form action="{{ route('planeaciones.cambiar_estado', $idEncabezado) }}"
                                                                      method="POST">
                                                                    @csrf

                                                                    <input type="hidden" name="estado" value="3">

                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="modalCorreccionLabel{{ $idEncabezado }}">
                                                                            Enviar a corrección
                                                                        </h5>

                                                                        <button type="button"
                                                                                class="close"
                                                                                data-dismiss="modal"
                                                                                aria-label="Cerrar">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>

                                                                    <div class="modal-body">
                                                                        <p class="mb-3">
                                                                            <strong>Materia:</strong> {{ $mat->materia }}<br>
                                                                            <strong>Grupo:</strong> {{ $mat->grupo }}<br>
                                                                            <strong>Docente:</strong>
                                                                            {{ $mat->docente ?? $mat->nombre_docente ?? $mat->nombre_personal ?? 'Docente no disponible' }}
                                                                        </p>

                                                                        <div class="form-group">
                                                                            <label>
                                                                                Comentarios para el docente:
                                                                            </label>

                                                                            <textarea class="form-control"
                                                                                      name="comentarios"
                                                                                      rows="5"
                                                                                      maxlength="2000"
                                                                                      required
                                                                                      placeholder="Describe qué debe corregir el docente."></textarea>
                                                                        </div>
                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-dismiss="modal">
                                                                            Cancelar
                                                                        </button>

                                                                        <button type="submit"
                                                                                class="btn btn-warning">
                                                                            Enviar corrección
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Modal: Rechazar --}}
                                                    <div class="modal fade modal-planeacion"
                                                         id="modalRechazo{{ $idEncabezado }}"
                                                         tabindex="-1"
                                                         role="dialog"
                                                         aria-labelledby="modalRechazoLabel{{ $idEncabezado }}"
                                                         aria-hidden="true">

                                                        <div class="modal-dialog modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <form action="{{ route('planeaciones.cambiar_estado', $idEncabezado) }}"
                                                                      method="POST">
                                                                    @csrf

                                                                    <input type="hidden" name="estado" value="4">

                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="modalRechazoLabel{{ $idEncabezado }}">
                                                                            Rechazar planeación
                                                                        </h5>

                                                                        <button type="button"
                                                                                class="close"
                                                                                data-dismiss="modal"
                                                                                aria-label="Cerrar">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>

                                                                    <div class="modal-body">
                                                                        <p class="mb-3">
                                                                            <strong>Materia:</strong> {{ $mat->materia }}<br>
                                                                            <strong>Grupo:</strong> {{ $mat->grupo }}<br>
                                                                            <strong>Docente:</strong>
                                                                            {{ $mat->docente ?? $mat->nombre_docente ?? $mat->nombre_personal ?? 'Docente no disponible' }}
                                                                        </p>

                                                                        <div class="form-group">
                                                                            <label>
                                                                                Motivo del rechazo:
                                                                            </label>

                                                                            <textarea class="form-control"
                                                                                      name="comentarios"
                                                                                      rows="5"
                                                                                      maxlength="2000"
                                                                                      required
                                                                                      placeholder="Describe el motivo del rechazo."></textarea>
                                                                        </div>
                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                                class="btn btn-secondary"
                                                                                data-dismiss="modal">
                                                                            Cancelar
                                                                        </button>

                                                                        <button type="submit"
                                                                                class="btn btn-danger">
                                                                            Rechazar planeación
                                                                        </button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($materiasRevision->isEmpty())
                            <div class="alert alert-info">
                                No hay planeaciones enviadas para revisión en esta retícula.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
