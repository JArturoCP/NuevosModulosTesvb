@extends('layouts.template')

@section('content')
    <style type="text/css">
        .borde {
            border: 1px solid black;
        }

        .modal-comentarios-planeacion .modal-dialog {
            max-width: 720px;
            width: calc(100% - 30px);
        }

        .modal-comentarios-planeacion .modal-title {
            font-size: 1.15rem !important;
            line-height: 1.3;
            white-space: normal;
            word-break: break-word;
            margin-right: 15px;
        }

        .modal-comentarios-planeacion .modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .modal-comentarios-planeacion .modal-body {
            overflow-wrap: break-word;
            word-break: normal;
        }

        .modal-comentarios-planeacion .detalle-comentario {
            background: #f8f9fa;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 15px;
        }

        .modal-comentarios-planeacion .close {
            margin-left: auto;
            font-size: 1.6rem;
            line-height: 1;
        }

        .estado-planeacion-box {
            padding: 20px;
            text-align: center;
        }

        .estado-planeacion-badge {
            font-size: 15px;
            padding: 10px 14px;
            border-radius: 8px;
        }

        .acciones-planeacion-final {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .unidad-toolbar {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 10px;
            margin: 12px;
        }

        .unidad-toolbar-header {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .unidad-metric {
            background: white;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            padding: 6px 10px;
            min-width: 170px;
            text-align: center;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .unidad-actions-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(220px, 1fr));
            gap: 10px;
        }

        .unidad-action-group {
            background: white;
            border: 1px solid #e1e1e1;
            border-left: 4px solid #43a1d2;
            border-radius: 8px;
            padding: 10px;
        }

        .unidad-action-group h6 {
            font-weight: bold;
            margin-bottom: 5px;
            color: #1a386a;
            font-size: 0.95rem;
        }

        .unidad-action-group p {
            margin-bottom: 8px;
            font-size: 0.82rem;
            line-height: 1.35;
            color: #666;
        }

        .unidad-action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: flex-start;
        }

        .unidad-action-buttons form {
            display: inline-block;
            margin: 0;
        }

        .unidad-action-group.control-admin {
            border-left-color: #f6c23e;
        }

        .unidad-action-group.evaluacion-realimentacion {
            border-left-color: #36b9cc;
        }

        .unidad-help-alert {
            background: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
            border-radius: 8px;
            padding: 6px 8px;
            font-size: 0.78rem;
            line-height: 1.35;
            margin-bottom: 8px;
        }

        .unidad-readonly-alert {
            margin: 15px;
            padding: 12px;
            background: #eafaf1;
            border: 1px solid #b7ebc6;
            color: #1e7e34;
            border-radius: 8px;
            text-align: center;
        }

        .unidad-secondary-actions {
            text-align: center;
            padding: 10px;
        }

        .unidad-secondary-actions .btn {
            margin: 4px;
        }

        /*
         * Botones compactos dentro de las tarjetas 1, 2 y 3.
         */
        .unidad-action-group .btn-icon-split {
            display: inline-flex !important;
            align-items: center;
            font-size: 0.82rem !important;
            line-height: 1.1 !important;
            border-radius: 7px !important;
            min-height: 34px !important;
            max-width: 285px;
        }

        .unidad-action-group .btn-icon-split .icon {
            padding: 0.34rem 0.5rem !important;
            min-width: 34px !important;
            font-size: 0.8rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .unidad-action-group .btn-icon-split .text {
            padding: 0.34rem 0.65rem !important;
            font-size: 0.82rem !important;
            white-space: normal;
            text-align: left;
        }

        .unidad-action-group .text-success,
        .unidad-action-group .text-muted {
            font-size: 0.85rem;
            line-height: 1.35;
            display: inline-block;
        }

        .fechas-incompletas-card {
            margin: 16px;
            border: 1px solid #f6c23e;
            border-left: 5px solid #f6c23e;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .fechas-incompletas-header {
            background: #fff8df;
            padding: 14px 16px;
            border-bottom: 1px solid #f6c23e;
        }

        .fechas-incompletas-header h5 {
            margin: 0 0 5px;
            color: #856404;
            font-weight: bold;
        }

        .fechas-incompletas-header p {
            margin: 0;
            color: #6c5a16;
            font-size: 0.9rem;
        }

        .fechas-incompletas-table {
            margin-bottom: 0;
        }

        .fechas-incompletas-table td,
        .fechas-incompletas-table th {
            vertical-align: middle;
        }

        .fecha-incompleta-faltante {
            display: inline-block;
            margin: 2px;
            padding: 4px 7px;
            border-radius: 12px;
            background: #f8d7da;
            color: #721c24;
            font-size: 0.78rem;
        }

        @media (max-width: 992px) {
            .unidad-actions-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .modal-comentarios-planeacion .modal-dialog {
                margin: 10px;
                width: auto;
            }

            .unidad-action-group .btn-icon-split {
                max-width: 100%;
            }
        }
    </style>

    @php
        $num_ses = 0;
        $num_pp = 0;
        $fechas_para_planear = $fechas_para_planear ? $fechas_para_planear : array();
        $fechasOcupadasIncompletas = $fechasOcupadasIncompletas ?? collect();

        /*
         * Estados de la planeación:
         * 0 = No enviada
         * 1 = Enviada / pendiente
         * 2 = Aceptada
         * 3 = En corrección
         * 4 = Rechazada
         */
        $estadoPdfActual = (int) ($estado_pdf ?? 0);

        $estadoPlaneacionTexto = [
            0 => 'No enviada',
            1 => 'Enviada / pendiente',
            2 => 'Aceptada',
            3 => 'En corrección',
            4 => 'Rechazada',
        ][$estadoPdfActual] ?? 'Sin estado';

        $estadoPlaneacionClase = [
            0 => 'badge-secondary',
            1 => 'badge-warning',
            2 => 'badge-success',
            3 => 'badge-info',
            4 => 'badge-danger',
        ][$estadoPdfActual] ?? 'badge-secondary';

        /*
         * Si NO está aceptada, se permite enviar.
         * Si está aceptada, se permite imprimir.
         */
        $puedeEnviarPlaneacion = $estadoPdfActual !== 2;
        $puedeImprimirPlaneacion = $estadoPdfActual === 2;
    @endphp

    <span class="badge badge-pill badge-primary" style="float: right;margin-top: -35px; background: #43a1d2;">
        <label>{{ $vista_docente[0]->nombre }}</label>
        {{ $vista_docente[0]->periodo }}
    </span>

    <div class="w3-card-4" style="max-width: 100rem;">
        <nav aria-label="breadcrumb" style="margin-top: 20px;">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/vista_docentes">Programas de Estudio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Planear</li>
            </ol>
        </nav>

        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color:white;font-size: 1.75rem;">
                PLANEACION DE {{ $datos_materia_docente[0]->materia }}
            </h1>
        </header>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <h4 class="alert-heading">Error al tratar de dar de alta una sesion!</h4>
                <p>Verifique que al menos un elemento de cada categoria sea seleccionado.</p>
            </div>
        @endif

        @if (count($fechas_para_planear) == 0)
            <div class="alert alert-danger alert-dismissible">
                <h4 class="alert-heading">No hay fechas disponibles para planear.</h4>
                @if($fechasOcupadasIncompletas->isNotEmpty())
                    <p>
                        Se detectaron fechas ocupadas por sesiones incompletas. Revise el apartado
                        <strong>Fechas ocupadas e incompletas</strong> y elimine únicamente los registros que desee liberar.
                    </p>
                @else
                    <p>Verifique el calendario del periodo, días no laborables, vacaciones y horario de la asignatura.</p>
                @endif
            </div>
        @endif

        @if($fechasOcupadasIncompletas->isNotEmpty())
            <div class="fechas-incompletas-card">
                <div class="fechas-incompletas-header">
                    <h5>
                        <i class="fas fa-exclamation-triangle"></i>
                        Fechas ocupadas e incompletas
                    </h5>
                    <p>
                        Estos registros existen en la secuencia didáctica, pero les falta información requerida.
                        Por esa razón ocupan la fecha aunque no aparezcan como sesiones completas en la tabla.
                    </p>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover fechas-incompletas-table">
                        <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Fecha ocupada</th>
                            <th>Unidad</th>
                            <th>Información faltante</th>
                            <th style="width: 150px;">Acción</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($fechasOcupadasIncompletas as $sesionIncompleta)
                            <tr>
                                <td>{{ $sesionIncompleta->id_secuencia }}</td>
                                <td><strong>{{ $sesionIncompleta->fecha_formateada }}</strong></td>
                                <td>
                                    @if($sesionIncompleta->unidad)
                                        Unidad {{ $sesionIncompleta->unidad }}
                                        @if($sesionIncompleta->nombre_unidad)
                                            <br><small class="text-muted">{{ $sesionIncompleta->nombre_unidad }}</small>
                                        @endif
                                    @else
                                        <span class="text-danger">Sin unidad válida</span>
                                    @endif
                                </td>
                                <td>
                                    @foreach($sesionIncompleta->faltantes as $faltante)
                                        <span class="fecha-incompleta-faltante">{{ $faltante }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($estadoPdfActual !== 2)
                                        <form action="{{ route('eliminar-sesion', $sesionIncompleta->id_secuencia) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Eliminar registro incompleto y liberar fecha"
                                                    onclick="confirmDeletion(event)">
                                                <i class="fas fa-unlock-alt"></i>
                                                Liberar fecha
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge badge-success">Planeación aceptada</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if($fechas_para_planear && count($fechas_para_planear) > 0)
            <div class="w3-container">
                <div class="card-body">
                    <a class="btn btn-success mb-2" style="float: right;" href="{{ asset('storage/'.$temario->enlace) }}" target="_blank">
                        Ver Temario
                    </a>

                    <table class="table table-bordered">
                        <tr>
                            <th scope="col" colspan="2">Materia</th>
                            <td>{{ $datos_materia_docente[0]->materia }}</td>
                            <th scope="col" colspan="2">Grupo</th>
                            <td>{{ $datos_materia_docente[0]->grupo }}</td>
                        </tr>

                        <tbody>
                        <tr>
                            <th scope="row" colspan="2">Competencia</th>
                            <td colspan="5">{{ $datos_materia_docente[0]->competencia_d }}</td>
                        </tr>

                        <tr>
                            @if(sizeof($fechas_para_planear) > 0)
                                <th scope="row">Número de Sesiones de la asignatura</th>
                                <td>{{ count($fechas_para_planear) }}</td>
                                <th scope="row">Fecha de Inicio de la primera sesión de clases</th>
                                <td>{{ $fechas_para_planear[0] }}</td>
                                <th scope="row">Fecha de Término de la última sesión de clases</th>
                                <td>{{ $fechas_para_planear[count($fechas_para_planear) - 1] }}</td>
                            @endif
                        </tr>

                        <tr>
                            <th scope="row" colspan="6">Referencias</th>
                        </tr>

                        <tr>
                            <td colspan="6">{{ $datos_materia_docente[0]->fuentes_i }}</td>
                        </tr>
                        </tbody>
                    </table>

                    <table class="table table-bordered">
                        <tr>
                            <th colspan="9" class="borde" style="text-align: center;background-color: #D9D9D9">
                                Analisis de Contexto.
                            </th>
                        </tr>

                        <tbody>
                        <tr>
                            <th scope="row">Numero Estudiantes</th>
                            <td colspan="4">{{ $result->total_alumnos }}</td>
                            <th scope="row">Hombres</th>
                            <td>{{ $result->estudiantes_hombres }}</td>
                            <th scope="row">Mujeres</th>
                            <td>{{ $result->estudiantes_mujeres }}</td>
                        </tr>

                        <tr>
                            <th scope="row">
                                <div>
                                    <span>Índices de aprovechamiento de asignaturas por grupo, del periodo anterior o puntaje del examen de ingreso: Índice de Aprovechamiento</span>

                                    <div class="btn-group btn-group-sm mt-2" role="group">
                                        @if(!$indice)
                                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal_indices">
                                                <i class="fas fa-plus-circle" data-toggle="tooltip" title="Agregar Índice"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalEditarIndice">
                                                <i class="far fa-edit" data-toggle="tooltip" title="Editar Índice"></i>
                                            </button>

                                            <form action="{{ route('eliminar.indice', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" method="POST"
                                                  onsubmit="confirm" style="display:inline-block; margin-left: 2px">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Eliminar Índice"
                                                        onclick="confirmDeletion(event)">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </th>

                            <td colspan="8">
                                @if($indice)
                                    <ul>
                                        @php
                                            $lines = explode("\n", $indice->desc_indice);
                                        @endphp

                                        @foreach($lines as $line)
                                            <li>{!! nl2br(e($line)) !!}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    Sin registros
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">Numero de Estudiantes en curso de repetición</th>
                            <td colspan="4">{{ $result->estudiantes_repeticion }}</td>
                            <th scope="row">Numero de estudiantes en curso especial</th>
                            <td colspan="4">{{ $result->estudiantes_especial }}</td>
                        </tr>

                        <tr>
                            <th scope="row">Numero Estudiantes con Discapacidad</th>
                            <td colspan="4">{{ $result->estudiantes_discapacidad }}</td>

                            <th scope="row">
                                <div>
                                    <span>Tipo de Discapacidad</span>

                                    <div class="btn-group btn-group-sm mt-2" role="group">
                                        @if(!$descripcion)
                                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#myModalD">
                                                <i class="fas fa-plus-circle" data-toggle="tooltip" title="Añadir Discapacidad"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modalEditarDescripcion">
                                                <i class="far fa-edit" data-toggle="tooltip" title="Editar Discapacidad"></i>
                                            </button>

                                            <form action="{{ route('eliminar.descripcion', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" method="POST" style="display:inline; margin-left: 2px">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Eliminar Discapacidad"
                                                        onclick="confirmDeletion(event)">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </th>

                            <td colspan="4">
                                @if($descripcion)
                                    <ul>
                                        @php
                                            $lines = explode("\n", $descripcion->descripcion);
                                        @endphp

                                        @foreach($lines as $line)
                                            <li>{!! nl2br(e($line)) !!}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    Sin registros
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">
                                <div>
                                    <span>Resultados y análisis de la evaluación diagnóstica:</span>

                                    <div class="btn-group btn-group-sm mt-2" role="group">
                                        @if ($descripciondiagnostico)
                                            <button type="button" class="btn btn-sm btn-success" title="Editar"
                                                    data-toggle="modal" data-target="#modalEditarDiagnostico">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <form action="{{ route('eliminar.diagnostico', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}"
                                                  method="POST" onclick="confirmDeletion(event)" style="display:inline-block; margin-left:2px">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-success" title="Registrar Descripción"
                                                    data-toggle="modal" data-target="#modalGuardarDiagnostico">
                                                <i class="fas fa-plus-circle" data-toggle="tooltip" title="Registrar Descripción"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </th>

                            <td colspan="8">
                                @if ($descripciondiagnostico)
                                    <div>
                                        <ul>
                                            @php
                                                $lines = explode("\n", $descripciondiagnostico->descripcion);
                                            @endphp

                                            @foreach ($lines as $line)
                                                <li>{!! nl2br(e($line)) !!}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @else
                                    <span>Sin registros</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th scope="row">Archivo PDF (Opcional).</th>

                            <td colspan="8">
                                @if(!$archivo = \App\Models\Planeaciones\Archivo::where('id_temario', $id_temario)->where('grupo', $grupo)->first())
                                    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modalCargarPDF">
                                        Cargar PDF
                                    </button>
                                @endif

                                @if($archivo)
                                    <a href="{{ route('ver.pdf', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}">
                                        <button type="button" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye" data-toggle="tooltip" title="Ver PDF"></i>
                                        </button>
                                    </a>

                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEditarPDF">
                                        <i class="fas fa-edit" data-toggle="tooltip" title="Cambiar PDF"></i>
                                    </button>

                                    <form action="{{ route('borrar.pdf', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" method="post" onclick="confirmDeletion(event)" style="display:inline;">
                                        @csrf

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash" data-toggle="tooltip" title="Borrar PDF"></i>
                                        </button>
                                    </form>
                                @else
                                    <p>No hay archivo PDF cargado.</p>
                                @endif
                            </td>
                        </tr>

                        <div class="modal fade" id="modalCargarPDF" tabindex="-1" aria-labelledby="modalCargarPDFLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalCargarPDFLabel">Cargar Nuevo PDF</h5>
                                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar">x</button>
                                    </div>

                                    <div class="modal-body">
                                        <form action="{{ route('cargar.pdf', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" method="post" enctype="multipart/form-data">
                                            @csrf

                                            <div class="mb-3">
                                                <label for="pdfFile" class="form-label">Seleccionar archivo PDF</label>
                                                <input type="file" class="form-control" id="pdfFile" name="pdf_file" required>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Cargar PDF</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalEditarPDF" tabindex="-1" aria-labelledby="modalEditarPDFLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalEditarPDFLabel">Editar PDF Existente</h5>
                                        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar">x</button>
                                    </div>

                                    <div class="modal-body">
                                        <form action="{{ route('editar.pdf', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" method="post" enctype="multipart/form-data">
                                            @csrf

                                            <div class="mb-3">
                                                <label for="editarPdfFile" class="form-label">Seleccionar nuevo archivo PDF</label>
                                                <input type="file" class="form-control" id="editarPdfFile" name="pdf_file" required>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </tbody>
                    </table>

                    <div>
                        <div class="accordion" id="accordionExample">
                            @foreach($unidades as $key => $unidad)
                                <div class="accordion-item">
                                    <div class="card-header" id="heading{{ $unidad->id_unidad }}">
                                        <h5 class="mb-0">
                                            <button class="btn unidad-toggle"
                                                    type="button"
                                                    data-toggle="collapse"
                                                    data-target="#collapse{{ $unidad->id_unidad }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapse{{ $unidad->id_unidad }}"
                                                    style="width: 100%; text-align: left;">
                                                Unidad {{ $unidad->numero }}: "{{ $unidad->nombre }}"
                                            </button>
                                        </h5>
                                    </div>

                                    <div id="collapse{{ $unidad->id_unidad }}"
                                         class="collapse accordion-collapse"
                                         data-unidad-id="{{ $unidad->id_unidad }}"
                                         data-unidad-numero="{{ $unidad->numero }}"
                                         aria-labelledby="heading{{ $unidad->id_unidad }}"
                                         data-parent="#accordionExample">

                                        <div class="accordion-body">
                                            <div class="card shadow mb-4">

                                                @php
                                                    $fechaEvaUnidad = $fecha_eva->firstWhere("id_unidad", $unidad->id_unidad);
                                                    $horasUnidadActual = collect($horasPorUnidad)->firstWhere('id_unidad', $unidad->id_unidad);
                                                @endphp

                                                <div class="unidad-toolbar">
                                                    <div class="unidad-toolbar-header">
                                                        <div class="unidad-metric">
                                                            Sesiones Teóricas:
                                                            {{ $horasUnidadActual['total_teoria'] ?? 0 }}
                                                        </div>

                                                        <div class="unidad-metric">
                                                            Sesiones Prácticas:
                                                            {{ $horasUnidadActual['total_practica'] ?? 0 }}
                                                        </div>
                                                    </div>

                                                    @if($estado_pdf != 2)
                                                        <div class="unidad-actions-grid">

                                                            <div class="unidad-action-group">
                                                                <h6>1. Planeación de sesiones</h6>
                                                                <p>
                                                                    Registra las sesiones ordinarias de clase de esta unidad:
                                                                    fecha, tema, producto y estrategia.
                                                                </p>

                                                                <div class="unidad-action-buttons">
                                                                    <a type="button"
                                                                       data-toggle="tooltip"
                                                                       title="Agregar sesión"
                                                                       href="{{ route('editPlaneacion', [$datos_materia_docente[0]->id_temario, $unidad->id_unidad, $datos_materia_docente[0]->grupo, $id_encabezado]) }}"
                                                                       class="btn btn-info btn-icon-split js-recordar-unidad"
                                                                       data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                        <span class="icon text-white-50">
                                                                            <i class="fas fa-plus-circle"></i>
                                                                        </span>
                                                                        <span class="text">Agregar sesión</span>
                                                                    </a>
                                                                </div>
                                                            </div>

                                                            <div class="unidad-action-group control-admin">
                                                                <h6>2. Control administrativo</h6>
                                                                <p>
                                                                    Registra o modifica las fechas de evaluación,
                                                                    realimentación y entrega de calificaciones.
                                                                </p>

                                                                <div class="unidad-help-alert">
                                                                    <strong>Importante:</strong>
                                                                    si una misma fecha de evaluación será compartida por dos unidades,
                                                                    primero registra o selecciona la fecha en la unidad posterior y regresa a la
                                                                    unidad compartida a dar clic en el botón Compartir fecha con otra unidad.
                                                                </div>

                                                                <div class="unidad-action-buttons">
                                                                    @if(!$fechaEvaUnidad)
                                                                        <a type="button"
                                                                           data-toggle="tooltip"
                                                                           title="Agregar evaluación"
                                                                           href="{{ route('CreateFechaEva', [$unidad->id_unidad, $datos_materia_docente[0]->grupo, $id_encabezado]) }}"
                                                                           class="btn btn-warning btn-icon-split js-recordar-unidad"
                                                                           data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                            <span class="icon text-white-50">
                                                                                <i class="fas fa-plus-circle"></i>
                                                                            </span>
                                                                            <span class="text">Agregar evaluación</span>
                                                                        </a>
                                                                    @else
                                                                        <a type="button"
                                                                           data-toggle="tooltip"
                                                                           title="Editar evaluación"
                                                                           href="{{ route('ControlAdmin.edit', $fechaEvaUnidad->id_control_admin) }}"
                                                                           class="btn btn-warning btn-icon-split js-recordar-unidad"
                                                                           data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                            <span class="icon text-white-50">
                                                                                <i class="fas fa-edit"></i>
                                                                            </span>
                                                                            <span class="text">Editar evaluación</span>
                                                                        </a>

                                                                        <form action="{{ route('ControlAdmin.destroy', $fechaEvaUnidad->id_control_admin) }}"
                                                                              method="post"
                                                                              data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                            @csrf
                                                                            @method("DELETE")

                                                                            <button type="submit"
                                                                                    data-toggle="tooltip"
                                                                                    title="Eliminar evaluación"
                                                                                    class="btn btn-danger btn-icon-split"
                                                                                    onclick="confirmDeletion(event)">
                                                                                <span class="icon text-white-50">
                                                                                    <i class="fas fa-trash"></i>
                                                                                </span>
                                                                                <span class="text">Eliminar evaluación</span>
                                                                            </button>
                                                                        </form>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            <div class="unidad-action-group evaluacion-realimentacion">
                                                                <h6>3. Evaluación y realimentación</h6>

                                                                <p>
                                                                    Este botón habilita la planeación de sesiones dentro
                                                                    de las fechas de evaluación y realimentación.
                                                                </p>

                                                                <div class="unidad-action-buttons">
                                                                    @if($fechaEvaUnidad && $fechaEvaUnidad->habilitado != 1)
                                                                        <form action="{{ route('habilitarPlanearEva', $fechaEvaUnidad->id_control_admin) }}"
                                                                              method="POST"
                                                                              class="js-confirmar-liberar-fechas"
                                                                              data-toggle="tooltip"
                                                                              data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                            @csrf
                                                                            @method('PATCH')

                                                                            <button type="submit" class="btn btn-info btn-icon-split">
                                                                                <span class="icon text-white-50">
                                                                                    <i class="fas fa-check-circle"></i>
                                                                                </span>
                                                                                <span class="text">Planear en evaluación y realimentación</span>
                                                                            </button>
                                                                        </form>
                                                                    @elseif($fechaEvaUnidad && $fechaEvaUnidad->habilitado == 1)
                                                                        <span class="text-success">
                                                                            <i class="fas fa-check-circle"></i>
                                                                            Ya está habilitado para planear en evaluación y realimentación.
                                                                        </span>
                                                                    @else
                                                                        <span class="text-muted">
                                                                            Primero registra las fechas de evaluación para habilitar esta opción.
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="unidad-readonly-alert">
                                                            <i class="fas fa-check-circle"></i>
                                                            La planeación fue aceptada. No se permiten modificaciones en sesiones ni evaluaciones.
                                                        </div>
                                                    @endif
                                                </div>

                                                <table class="table" style="table-layout: fixed;">
                                                    <thead>
                                                    <tr>
                                                        <th># sesión</th>
                                                        <th>Fecha sesión</th>
                                                        <th>Tema</th>
                                                        <th>Producto</th>
                                                        <th>Estrategia</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    @php
                                                        $sesionesOrdenadas = $unidad->sesiones->sortBy('fecha_sesion');
                                                        $sesionesAgrupadas = $sesionesOrdenadas->groupBy('fecha_sesion');
                                                    @endphp

                                                    @foreach($sesionesAgrupadas as $fecha => $sesiones)
                                                        @php
                                                            $subtemasAgrupados = $sesiones->groupBy(function($sesion) {
                                                                return $sesion->subtema_descripcion ?? $sesion->evento_descripcion;
                                                            });

                                                            $totalSubtemas = $subtemasAgrupados->count();

                                                            $productosUnicos = $sesiones->pluck('producto_descripcion')->unique()->filter();
                                                            $estrategiasUnicas = $sesiones->pluck('estrategias')->unique()->filter();
                                                        @endphp

                                                        @foreach($subtemasAgrupados as $subtema => $sesionesPorSubtema)
                                                            <tr>
                                                                @if ($loop->first)
                                                                    <td rowspan="{{ $totalSubtemas }}" style="word-wrap: break-word; border: 1px solid #ddd; text-align: center;">
                                                                        {{ $loop->parent->iteration }}
                                                                    </td>

                                                                    <td rowspan="{{ $totalSubtemas }}" style="word-wrap: break-word; border: 1px solid #ddd; text-align: center;">
                                                                        {{ $fecha }}
                                                                    </td>
                                                                @endif

                                                                <td style="word-wrap: break-word; border: 1px solid #ddd;">
                                                                    {{ $subtema }}
                                                                </td>

                                                                @if ($loop->first)
                                                                    <td rowspan="{{ $totalSubtemas }}" style="word-wrap: break-word; border: 1px solid #ddd;">
                                                                        {!! $productosUnicos->isNotEmpty() ? $productosUnicos->implode('<br>') : 'Sin Productos' !!}
                                                                    </td>
                                                                @endif

                                                                @if ($loop->first)
                                                                    <td rowspan="{{ $totalSubtemas }}" style="word-wrap: break-word; border: 1px solid #ddd;">
                                                                        {!! $estrategiasUnicas->isNotEmpty() ? $estrategiasUnicas->implode('<br>') : 'Sin Estrategia' !!}
                                                                    </td>
                                                                @endif

                                                                @if ($loop->first)
                                                                    @if($estado_pdf != 2)
                                                                        <td rowspan="{{ $totalSubtemas }}" style="border: 1px solid #ddd;">
                                                                            <form action="{{ route('eliminar-sesion', $sesiones->first()->id_secuencia) }}"
                                                                                  method="POST"
                                                                                  data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                                @csrf
                                                                                @method('DELETE')

                                                                                <button type="submit"
                                                                                        data-toggle="tooltip"
                                                                                        title="Eliminar Sesión"
                                                                                        class="btn"
                                                                                        onclick="confirmDeletion(event)">
                                                                                    <i class="fas fa-trash"></i>
                                                                                </button>
                                                                            </form>

                                                                            <form action="{{ route('updatePlaneacion', [$datos_materia_docente[0]->id_temario, $unidad->id_unidad, $datos_materia_docente[0]->grupo, $id_encabezado, $sesiones->first()->id_secuencia]) }}"
                                                                                  method="POST"
                                                                                  class="js-recordar-unidad-submit"
                                                                                  data-unidad-activa="collapse{{ $unidad->id_unidad }}"
                                                                                  style="display: inline;">
                                                                                @csrf

                                                                                <button type="submit"
                                                                                        class="btn btn-info btn-icon-split js-recordar-unidad"
                                                                                        data-unidad-activa="collapse{{ $unidad->id_unidad }}"
                                                                                        data-toggle="tooltip"
                                                                                        title="Editar sesión">
                                                                                    <span class="icon text-white-50">
                                                                                        <i class="fas fa-edit"></i>
                                                                                    </span>
                                                                                    <span class="text">Editar sesión</span>
                                                                                </button>
                                                                            </form>
                                                                        </td>
                                                                    @else
                                                                        <td rowspan="{{ $totalSubtemas }}" style="border: 1px solid #ddd;">
                                                                            La planeación fue aceptada
                                                                        </td>
                                                                    @endif
                                                                @endif
                                                            </tr>
                                                        @endforeach

                                                        @if($loop->last)
                                                            <tr>
                                                                <td colspan="6" style="text-align: center; background-color: #f0f0f0; border: 1px solid #ddd;">
                                                                    Evaluación: {{ $unidad->fecha_evaluacion ?? 'No hay evaluación' }}
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td colspan="6" style="text-align: center; background-color: #f0f0f0; border: 1px solid #ddd;">
                                                                    Realimentación: {{ $unidad->fecha_revision ?? 'No hay evaluación' }}
                                                                </td>
                                                            </tr>
                                                        @endif

                                                    @endforeach

                                                    @if($unidad->sesiones->isEmpty())
                                                        <tr>
                                                            <td colspan="6">No hay sesiones registradas para esta unidad.</td>
                                                        </tr>
                                                    @endif
                                                    </tbody>
                                                </table>

                                                @php $total = 0; @endphp

                                                @foreach($ejes as $eje)
                                                    @php
                                                        $factores = $eje->getFactoresEjes($unidad->id_unidad, $eje->id, $id_encabezado);

                                                        foreach ($factores as $factor) {
                                                            $total += $factor->ponderacion;
                                                        }
                                                    @endphp
                                                @endforeach

                                                @if ($total > 0)
                                                    <table class="borde">
                                                        <tr class="borde">
                                                            <th colspan="3" class="borde"
                                                                style="text-align: center; background-color: #A6A6A6">
                                                                CRITERIOS DE EVALUACIÓN
                                                            </th>
                                                        </tr>

                                                        <tr class="borde"
                                                            style="text-align: center; background-color: #A6A6A6">
                                                            <th colspan="2" style="text-align: end; margin-right: 20px">
                                                                UNIDAD {{ $unidad->numero }}
                                                            </th>

                                                            <td>
                                                                <form id="eliminarSistemaEvaluacionForm"
                                                                      action="{{ route('eliminarSistemaEvaluacion') }}"
                                                                      method="POST"
                                                                      style="display: inline;"
                                                                      data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                    @csrf
                                                                    @method('DELETE')

                                                                    <input type="hidden" name="id_unidad" value="{{ $unidad->id_unidad }}">
                                                                    <input type="hidden" name="id_encabezado" value="{{ $id_encabezado }}">

                                                                    <button data-toggle="tooltip" data-placement="left"
                                                                            title="Eliminar sistema" type="button"
                                                                            class="btn btn-danger btn-sm"
                                                                            style="margin-left: 10px"
                                                                            onclick="confirmDeletion(event)">
                                                                        <i class="fas fa-trash-alt"></i>
                                                                    </button>

                                                                    <a data-toggle="tooltip" data-target="modalcriteriosedit" data-placement="bottom" title="Editar evaluación"
                                                                       href="{{ route('plan-sec-did.edit', [$unidad->id_unidad, $datos_materia_docente[0]->grupo, $id_encabezado]) }}"
                                                                       class="btn btn-sm btn-success js-recordar-unidad"
                                                                       data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                        <i class="far fa-edit"></i>
                                                                    </a>
                                                                </form>
                                                            </td>
                                                        </tr>

                                                        <tr class="borde"
                                                            style="text-align: center; background-color: #A6A6A6;">
                                                            <th class="borde">Ejes</th>
                                                            <th class="borde">Factores</th>
                                                            <th class="borde">Ponderaciones</th>
                                                        </tr>

                                                        @foreach($ejes as $eje)
                                                            @php
                                                                $factores = $eje->getFactoresEjes($unidad->id_unidad, $eje->id, $id_encabezado);
                                                                $aux = count($factores);
                                                            @endphp

                                                            <tr class="borde" style="text-align: center; background-color: #D9D9D9;">
                                                                <th class="borde" {{ $aux > 0 ? "rowspan=" . $aux : "" }}>
                                                                    {{ $eje->descripcion }}
                                                                </th>

                                                                @foreach($factores as $factor)
                                                                    @if($loop->index == 0)
                                                                        <th class="borde" style="background-color: white">
                                                                            {{ $factor->desc_factor }}
                                                                        </th>
                                                                        <th class="borde" style="background-color: white">
                                                                            {{ $factor->ponderacion }}%
                                                                        </th>
                                                            </tr>
                                                            @else
                                                                <tr class="borde" style="text-align: center">
                                                                    <th class="borde" style="background-color: white">
                                                                        {{ $factor->desc_factor }}
                                                                    </th>
                                                                    <th class="borde" style="background-color: white">
                                                                        {{ $factor->ponderacion }}%
                                                                    </th>
                                                                </tr>
                                                            @endif
                                                        @endforeach

                                                        @if($aux == 0)
                                                            <th></th>
                                                            <th></th>
                                                            </tr>
                                                        @endif
                                                        @endforeach

                                                        <tr class="borde" style="text-align: center">
                                                            <th class="borde" style="background-color:#D9D9D9" colspan="2">
                                                                TOTAL:
                                                            </th>
                                                            <th class="borde" colspan="1" style="background-color: #D9D9D9">
                                                                {{ $total }}%
                                                            </th>
                                                        </tr>
                                                    </table>
                                                @endif
                                            </div>

                                            <div class="unidad-secondary-actions">
                                                @if($estado_pdf != 2)
                                                    @if($total == 0)
                                                        <div style="display: inline-block; margin-right: 10px;">
                                                            <a type="button" data-toggle="tooltip" data-target="criterios"
                                                               href="{{ route('createSisEva', [$unidad->id_unidad, $datos_materia_docente[0]->grupo, $id_temario, $id_encabezado]) }}"
                                                               class="btn btn-info btn-icon-split js-recordar-unidad"
                                                               data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                <span class="icon text-white-50">
                                                                    <i class="fas fa-plus-circle"></i>
                                                                </span>
                                                                <span class="text">Agregar criterios de evaluación</span>
                                                            </a>
                                                        </div>
                                                    @endif

                                                    @if(!(isset($pp[$unidad->id_unidad]) && count($pp) > 0))
                                                        <div style="display: inline-block;">
                                                            <a type="button" data-toggle="tooltip"
                                                               href="{{ route('ProyectoPractica.create').'/?unidad='.$unidad->id_unidad . '&grupo='.$datos_materia_docente[0]->grupo }}"
                                                               class="btn btn-info btn-icon-split js-recordar-unidad"
                                                               data-unidad-activa="collapse{{ $unidad->id_unidad }}">
                                                                <span class="icon text-white-50">
                                                                    <i class="fas fa-plus-circle"></i>
                                                                </span>
                                                                <span class="text">Agregar Proyecto y/o práctica</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                @else
                                                    <span class="text-success">
                                                        <i class="fas fa-check-circle"></i>
                                                        La planeación fue aceptada. No se permiten modificaciones.
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if(count($pp) > 0)
                        <div style="padding: 20px;">
                            <table class="borde">
                                <tr class="borde">
                                    <th class="borde" colspan="6"
                                        style="text-align: center; background-color: #A6A6A6;">
                                        PLANEACIÓN DE PROYECTOS Y/O PRÁCTICAS
                                    </th>
                                </tr>

                                <tr class="borde" style="text-align: center;">
                                    <td style="background-color: #D9D9D9;" class="borde" width="10%">
                                        No. de Proyecto /Práctica
                                    </td>
                                    <td style="background-color: #D9D9D9;" class="borde" width="25%">
                                        Unidad
                                    </td>
                                    <td style="background-color: #D9D9D9;" class="borde" width="25%">
                                        Nombre del proyecto /práctica:
                                    </td>
                                    <td style="background-color: #D9D9D9;" class="borde" width="50%">
                                        Competencia
                                    </td>
                                    <td style="background-color: #D9D9D9;" class="borde" width="50%">
                                        Acciones
                                    </td>
                                </tr>

                                @foreach($pp as $pu)
                                    @foreach($pu as $p)
                                        <tr class="borde" style="text-align: center">
                                            <td style="text-align: center;" class="borde">
                                                {{ $num_pp = $num_pp + 1 }}
                                            </td>
                                            <td style="padding-left: 30px; text-align: center;" class="borde">
                                                {{ $p->numero }}
                                            </td>
                                            <td style="padding-left: 30px; text-align: center;" class="borde">
                                                {{ $p->Descripcion_p }}
                                            </td>
                                            <td style="text-align: justify; padding: 10px;" class="borde">
                                                {{ $p->competenciaU }}
                                            </td>
                                            <td>
                                                @if($estado_pdf != 2)
                                                    <div class="btn-group" role="group" aria-label="Acciones">
                                                        <form method="POST"
                                                              action="{{ route('ProyectoPractica.destroy', $p->id_plan_proyecto_practica) }}"
                                                              data-unidad-activa="collapse{{ $p->id_unidad }}">
                                                            @csrf
                                                            @method('delete')

                                                            <button data-toggle="tooltip" data-placement="left"
                                                                    title="Eliminar proyecto/practica" type="submit"
                                                                    class="btn btn-danger btn-sm"
                                                                    onclick="confirmDeletion(event)">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </form>

                                                        <a href="#"
                                                           class="btn btn-primary btn-sm js-recordar-unidad"
                                                           data-toggle="modal"
                                                           data-target="#editPlanModal"
                                                           data-id="{{ $p->id_plan_proyecto_practica }}"
                                                           data-unidad="{{ $p->id_unidad }}"
                                                           data-grupo="{{ $p->grupo }}"
                                                           data-descripcion="{{ $p->Descripcion_p }}"
                                                           data-unidad-activa="collapse{{ $p->id_unidad }}"
                                                           data-placement="left"
                                                           title="Editar proyecto/practica">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                @else
                                                    <span class="text-success">
                                                        Aceptada
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </table>
                        </div>
                    @endif

                    @if($fecha_eva && count($fecha_eva) > 0)
                        <div style="padding: 20px;">
                            <table style="border-collapse: collapse; width: 100%; height: 154px;" border="1">
                                <tbody>
                                <tr style="height: 22px;">
                                    <th class="borde" colspan="4" style="text-align: center; background-color: #A6A6A6;">
                                        SECUENCIA DE CONTROL ADMINISTRATIVO
                                    </th>
                                </tr>

                                <tr style="height: 44px;">
                                    <th class="borde" style="width: 25%; height: 66px;background-color: #D9D9D9;text-align: center" rowspan="2">
                                        Tema<br>(Unidades)
                                    </th>
                                    <th class="borde" colspan="3" style="text-align: center; background-color: #D9D9D9;">
                                        Evaluacion
                                    </th>
                                </tr>

                                <tr style="height: 22px;">
                                    <td style="height: 22px; width: 24.9476%;text-align: center; background-color: #D9D9D9">
                                        Evaluación:
                                    </td>
                                    <td style="width: 24.9476%; height: 22px;text-align: center; background-color: #D9D9D9">
                                        Realimentación de la<br>evaluación a los estudiantes:
                                    </td>
                                    <td style="width: 24.9476%; height: 22px;text-align: center; background-color: #D9D9D9">
                                        Registro de calificaciones al<br>Sistema de Gestión Institucional:
                                    </td>
                                </tr>

                                @foreach($fecha_eva as $x)
                                    <tr style="height: 22px;">
                                        <td style="width: 25%; height: 22px;text-align: center">
                                            {{ App\Helpers\NumberHelper::romanNumeral($x->numero) }} - {{ $x->nombre }}
                                        </td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center">
                                            {{ $x->fecha_evaluacion }}
                                        </td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center">
                                            {{ $x->fecha_revision }}
                                        </td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center">
                                            {{ $x->fecha_entrega }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="estado-planeacion-box">
                        <div style="margin-bottom: 15px;">
                            <span class="badge {{ $estadoPlaneacionClase }} estado-planeacion-badge">
                                Estado de la planeación: {{ $estadoPlaneacionTexto }}
                            </span>
                        </div>

                        <div class="acciones-planeacion-final">
                            @if($puedeEnviarPlaneacion)
                                <form action="{{ route('enviarpdf', ['id_materia' => $datos_materia_docente[0]->id_temario, 'grupoID' => $datos_materia_docente[0]->grupo]) }}"
                                      method="POST"
                                      class="js-form-enviar-planeacion"
                                      style="display: inline;">
                                    @csrf

                                    <input type="hidden"
                                           name="id_encabezado"
                                           value="{{ $datos_materia_docente[0]->id_encabezado }}">

                                    <button type="submit"
                                            class="btn btn-info btn-icon-split js-cerrar-unidades-planeacion"
                                            data-toggle="tooltip"
                                            title="Enviar planeación a revisión"
                                            style="border-radius: 8px; padding: 10px 20px; font-size: 16px;">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-paper-plane"></i>
                                        </span>
                                        <span class="text">
                                            {{ $estadoPdfActual === 0 ? 'Enviar Planeación' : 'Reenviar Planeación' }}
                                        </span>
                                    </button>
                                </form>
                            @endif

                            @if($puedeImprimirPlaneacion)
                                <form action="{{ route('generatePdf', ['id_materia' => $datos_materia_docente[0]->id_temario, 'grupoID' => $datos_materia_docente[0]->id_encabezado]) }}"
                                      method="GET"
                                      target="_blank"
                                      style="display: inline;">
                                    @csrf

                                    <input type="hidden"
                                           name="id_encabezado"
                                           value="{{ $datos_materia_docente[0]->id_encabezado }}">

                                    <button type="submit"
                                            class="btn btn-success btn-icon-split"
                                            data-toggle="tooltip"
                                            title="Imprimir planeación aceptada"
                                            style="border-radius: 8px; padding: 10px 20px; font-size: 16px;">
                                        <i class="fas fa-print"></i>
                                        <span class="text">Imprimir Planeación</span>
                                    </button>
                                </form>
                            @endif

                            @if(in_array($estadoPdfActual, [3, 4]))
                                <a type="button"
                                   data-toggle="tooltip"
                                   title="Ver comentarios de {{ $nombre_materia }}"
                                   href="javascript:void(0);"
                                   data-target="#modalComentarios{{ $id_materia }}-{{ $grupoE }}"
                                   onclick="loadComentarios({{ $id_materia }}, {{ $grupoE }})"
                                   class="btn btn-warning btn-icon-split"
                                   style="border-radius: 8px; padding: 10px 20px; font-size: 16px;">
                                    <i class="fas fa-comments"></i>
                                    <span class="text">Ver Comentarios</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Éxito',
                text: '{{ session('success') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

    <div class="modal fade modal-comentarios-planeacion"
         id="modalComentarios{{ $id_materia }}-{{ $grupoE }}"
         tabindex="-1"
         aria-labelledby="modalComentariosLabel{{ $id_materia }}-{{ $grupoE }}"
         aria-hidden="true">

        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title"
                        id="modalComentariosLabel{{ $id_materia }}-{{ $grupoE }}">
                        Comentarios de revisión
                    </h5>

                    <button type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="detalle-comentario">
                        <strong>Materia:</strong> {{ $nombre_materia }}<br>
                        <strong>Grupo:</strong> {{ $grupoE }}
                    </div>

                    <div id="comentariosContent{{ $id_materia }}-{{ $grupoE }}">
                        {{-- Los comentarios se cargarán dinámicamente aquí --}}
                    </div>
                </div>

            </div>
        </div>
    </div>

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

    <script>
        function loadComentarios(id_materia, grupo) {
            $.ajax({
                url: '/ver_comentarios/' + id_materia + '/' + grupo,
                method: 'GET',
                success: function(response) {
                    $('#comentariosContent' + id_materia + '-' + grupo).html(response.comentarios);
                    $('#modalComentarios' + id_materia + '-' + grupo).modal('show');
                },
                error: function() {
                    alert('Hubo un error al cargar los comentarios.');
                }
            });
        }

        function guardarUnidadActivaDesdeElemento(elemento) {
            const unidadActiva = $(elemento).data('unidad-activa');

            if (unidadActiva) {
                sessionStorage.setItem('planeacion_unidad_activa_{{ $id_encabezado }}', unidadActiva);
                sessionStorage.setItem('planeacion_unidad_activa_fecha_{{ $id_encabezado }}', Date.now().toString());
            }
        }

        function confirmDeletion(event) {
            event.preventDefault();

            const form = event.target.closest('form');

            if (form) {
                guardarUnidadActivaDesdeElemento(form);
            }

            Swal.fire({
                title: '¿Estás seguro?',
                text: "No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminarlo!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed && form) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        }

        function cerrarUnidadesAntesDeEnviarPlaneacion(form) {
            const storageKey = 'planeacion_unidad_activa_{{ $id_encabezado }}';
            const storageFechaKey = 'planeacion_unidad_activa_fecha_{{ $id_encabezado }}';

            /*
             * Al enviar o reenviar la planeación ya no queremos recordar
             * la última unidad editada, porque al regresar a la vista se volvía a abrir.
             */
            sessionStorage.removeItem(storageKey);
            sessionStorage.removeItem(storageFechaKey);

            /*
             * Quita el hash #collapseXXXX de la URL para que tampoco se restaure
             * la unidad desde el hash al recargar.
             */
            if (history.replaceState) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }

            /*
             * Cierra solo los collapses principales de unidades.
             * No toca los collapses internos de los modales.
             */
            $('#accordionExample .accordion-collapse.show').collapse('hide');
            $('#accordionExample [data-toggle="collapse"]').attr('aria-expanded', 'false');

            setTimeout(function () {
                HTMLFormElement.prototype.submit.call(form);
            }, 180);
        }

        $(document).on('click', '.js-cerrar-unidades-planeacion', function (event) {
            const form = this.closest('form');

            if (!form) {
                return;
            }

            event.preventDefault();
            cerrarUnidadesAntesDeEnviarPlaneacion(form);
        });

        /*
         * Confirmación específica para liberar las fechas de evaluación y realimentación.
         */
        $(document).on('submit', '.js-confirmar-liberar-fechas', function (event) {
            event.preventDefault();

            const form = this;

            guardarUnidadActivaDesdeElemento(form);

            Swal.fire({
                title: 'Confirmar liberación de fechas',
                text: '¿Está seguro que deseas liberar las dos fechas separadas para evaluación y realimentación?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#36b9cc',
                cancelButtonColor: '#858796',
                confirmButtonText: 'Sí, liberarlas',
                cancelButtonText: 'No, dejarlas como están',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        });

        (function () {
            const storageKey = 'planeacion_unidad_activa_{{ $id_encabezado }}';

            function esCollapseDeUnidadReal(idCollapse) {
                if (!idCollapse) {
                    return false;
                }

                const collapse = $('#' + idCollapse);

                return collapse.length > 0
                    && collapse.hasClass('accordion-collapse')
                    && collapse.data('unidad-id') !== undefined;
            }

            function resolverCollapse(idCollapse) {
                if (!idCollapse) {
                    return $();
                }

                /*
                 * Solo aceptamos collapses reales de unidad:
                 * collapse1365, collapse1366, etc.
                 *
                 * Ya NO convertimos #collapseProductos1 a Unidad 1,
                 * porque ese hash pertenece al modal interno y causaba que siempre regresara a Unidad 1.
                 */
                if (!esCollapseDeUnidadReal(idCollapse)) {
                    return $();
                }

                return $('#' + idCollapse);
            }

            function limpiarHashInternoDelModal() {
                const hashActual = window.location.hash
                    ? window.location.hash.replace('#', '')
                    : null;

                if (!hashActual) {
                    return;
                }

                /*
                 * Si el hash NO es una unidad real, lo quitamos.
                 * Ejemplos que se ignoran:
                 * #collapseProductos1
                 * #collapseEstrategias
                 * #collapseUnidad
                 */
                if (!esCollapseDeUnidadReal(hashActual) && history.replaceState) {
                    history.replaceState(null, '', window.location.pathname + window.location.search);
                }
            }

            function abrirUnidadActiva(idCollapse) {
                const collapse = resolverCollapse(idCollapse);

                if (!collapse.length) {
                    return;
                }

                $('.accordion-collapse').not(collapse).collapse('hide');

                collapse.collapse('show');

                const collapseIdReal = collapse.attr('id');

                if (collapseIdReal) {
                    sessionStorage.setItem(storageKey, collapseIdReal);

                    if (history.replaceState) {
                        history.replaceState(null, '', '#' + collapseIdReal);
                    }
                }

                setTimeout(function () {
                    const heading = $('#heading' + collapseIdReal.replace('collapse', ''));

                    if (heading.length) {
                        $('html, body').animate({
                            scrollTop: heading.offset().top - 90
                        }, 300);
                    }
                }, 350);
            }

            /*
             * Guardar unidad cuando el usuario abre manualmente un acordeón.
             */
            $(document).on('shown.bs.collapse', '.accordion-collapse', function () {
                if (!$(this).data('unidad-id')) {
                    return;
                }

                sessionStorage.setItem(storageKey, this.id);

                if (history.replaceState) {
                    history.replaceState(null, '', '#' + this.id);
                }
            });

            /*
             * Guardar unidad antes de salir por enlaces:
             * Agregar sesión, Editar evaluación, Agregar evaluación, criterios, proyecto, etc.
             */
            $(document).on('click', '.js-recordar-unidad', function () {
                guardarUnidadActivaDesdeElemento(this);
            });

            /*
             * Guardar unidad antes de enviar formularios:
             * Editar sesión, eliminar sesión, eliminar evaluación, liberar fechas, etc.
             */
            $(document).on('submit', 'form[data-unidad-activa]', function () {
                guardarUnidadActivaDesdeElemento(this);
            });

            /*
             * Guardar unidad al hacer clic en el encabezado de la unidad.
             */
            $(document).on('click', '.unidad-toggle', function () {
                const target = $(this).data('target');

                if (target) {
                    const idCollapse = target.replace('#', '');

                    if (esCollapseDeUnidadReal(idCollapse)) {
                        sessionStorage.setItem(storageKey, idCollapse);
                    }
                }
            });

            /*
             * Al cargar la vista:
             * 1. Prioriza la unidad guardada en sessionStorage.
             * 2. Si no hay unidad guardada, usa el hash solo si es una unidad real.
             * 3. Ignora hashes internos del modal como #collapseProductos1.
             */
            $(document).ready(function () {
                limpiarHashInternoDelModal();

                const unidadGuardada = sessionStorage.getItem(storageKey);

                const unidadDesdeHash = window.location.hash
                    ? window.location.hash.replace('#', '')
                    : null;

                if (unidadGuardada && esCollapseDeUnidadReal(unidadGuardada)) {
                    abrirUnidadActiva(unidadGuardada);
                    return;
                }

                if (unidadDesdeHash && esCollapseDeUnidadReal(unidadDesdeHash)) {
                    abrirUnidadActiva(unidadDesdeHash);
                }
            });
        })();
    </script>

    @include('planeaciones.vista_docente.modal_discapacidad')
    @include('planeaciones.vista_docente.modal_editar_discapacidad')
    @include('planeaciones.vista_docente.modal_fechas_disp')
    @include('planeaciones.vista_docente.modal_fechas_disp_edit')
    @include('planeaciones.vista_docente.modal_sistema_evaluacion')
    @include('planeaciones.vista_docente.modal_edit_sistemaeva')
    @include('planeaciones.vista_docente.modal_fechas_eva')
    @include('planeaciones.vista_docente.modal_proyecto_practica')
    @include('planeaciones.vista_docente.modal_edit_fechas_eva')
    @include('planeaciones.vista_docente.modal_guardar_diagnostico')
    @include('planeaciones.vista_docente.modal_editar_diagnostico')
    @include('planeaciones.vista_docente.editproyectopractica')
    @include('planeaciones.vista_docente.modal_indices')
    @include('planeaciones.vista_docente.modal_editar_indices')
@endsection
