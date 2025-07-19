@extends('layouts.template')
@section('content')
    <style type="text/css">
        .borde
        {
            border: 1px solid black;
        }
    </style>

    @php
        $num_ses = 0;
        $num_pp = 0;
        $fechas_para_planear = $fechas_para_planear? $fechas_para_planear:array();
    @endphp

    <span class="badge badge-pill badge-primary" style="float: right;margin-top: -35px; background: #43a1d2;">
    <label>{{$vista_docente[0]->nombre}}</label>
    {{$vista_docente[0]->periodo}}
    </span>

    <div class="w3-card-4 " style="max-width: 100rem;">
        <nav aria-label="breadcrumb" style="margin-top: 20px;">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/vista_docentes">Programas de Estudio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Planear</li>
            </ol>
        </nav>
        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color:white;font-size: 1.75rem;">PLANEACION DE {{$datos_materia_docente[0]->materia}}</h1>
        </header>
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <h4 class="alert-heading">Error al tratar de dar de alta una sesion!</h4>
                <p> Verifique que al menos un elemento de cada categoria sea seleccionado.</p>
            </div>
        @endif
        @if (count($fechas_para_planear)==0)
            <div class="alert alert-danger alert-dismissible">
                <h4 class="alert-heading">Error no existen fechas no laborales!</h4>
                <p>Al menos debe de registrar una fecha</p>
            </div>
        @endif

        @if($fechas_para_planear && count($fechas_para_planear) > 0)
            <div class="w3-container">
                <div class="card-body">
                    <a class="btn btn-success mb-2" style="float: right;" href="{{asset("storage/".$temario->enlace)}}" target="_blank">
                        Ver Temario
                    </a>
                    <table class="table table-bordered">
                        <tr>
                            <th scope="col" colspan="2">Materia</th>
                            <td>{{$datos_materia_docente[0]->materia}}</td>
                            <th scope="col" colspan="2">Grupo</th>
                            <td>{{$datos_materia_docente[0]->grupo}} </td>
                        </tr>
                        <tbody>
                        <tr>
                            <th scope="row" colspan="2">Competencia</th>
                            <td colspan="5">{{$datos_materia_docente[0]->competencia_d}}</td>
                        </tr>
                        <tr>
                            @if(sizeof($fechas_para_planear) >0)
                                <th scope="row">Número de Sesiones de la asignatura</th>
                                <td>{{count($fechas_para_planear)}}</td>
                                <th scope="row">Fecha de Inicio de la primera sesión de clases</th>
                                <td> {{$fechas_para_planear[0]}} </td>
                                <th scope="row">Fecha de Término de la última sesión de clases</th>
                                <td>{{$fechas_para_planear[count($fechas_para_planear) - 1]}}</td>
                            @endif
                        </tr>
                        <tr>
                            <th scope="row" colspan="6">Referencias</th>
                        </tr>
                        <tr>
                            <td colspan="6">{{$datos_materia_docente[0]->fuentes_i}}</td>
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
                                <!-- Cargar PDF -->
                                @if(!$archivo = \App\Models\Planeaciones\Archivo::where('id_temario', $id_temario)->where('grupo', $grupo)->first())
                                    <button type="button" class="btn  btn-info" data-toggle="modal" data-target="#modalCargarPDF">
                                        Cargar PDF
                                    </button>
                                @endif

                                <!-- Ver PDF -->
                                @if($archivo)
                                    <a href="{{ route('ver.pdf', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}">
                                        <button type="button" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye" data-toggle="tooltip" title="Ver PDF"></i>
                                        </button>
                                    </a>

                                    <!-- Mostrar botón para Editar PDF -->
                                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEditarPDF">
                                        <i class="fas fa-edit" data-toggle="tooltip" title="Cambiar PDF"></i>
                                    </button>

                                    <!-- Borrar PDF -->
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

                        <!-- Modal para Cargar PDF -->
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

                        <!-- Modal para Editar PDF -->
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
                            <div class="accordion" id="accordionExample" class="nav-link collapsed">
                                @foreach($unidades as $key => $unidad)
                                    <div class="accordion-item">
                                        <div class="card-header" id="heading{{$unidad->id_unidad}}">
                                            <h5 class="mb-0">
                                                <button class="btn" type="button" data-toggle="collapse"
                                                        style="width: 100%; text-align: left;"
                                                        data-target="#collapse{{$unidad->id_unidad}}"
                                                        aria-expanded="true"
                                                        aria-controls="collapse{{$unidad->id_unidad}}">
                                                    Unidad {{$unidad->numero}}: "{{$unidad->nombre}}"       {{-- --}}
                                                </button>
                                            </h5>
                                        </div>

                                        <div id="collapse{{$unidad->id_unidad}}" class="accordion-collapse collapse"
                                             aria-labelledby="heading{{$unidad->id_unidad}}"
                                             data-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <div class="card shadow mb-4">
                                                    <div>
                                                        <table class="table">
                                                            <thead>
                                                            @foreach($horasPorUnidad as $un)
                                                                @if($un['id_unidad'] == $unidad->id_unidad)
                                                                    <tr>
                                                                        <th>
                                                                            Sesiones Teóricas: {{ $un['total_teoria'] ?? 0 }}
                                                                        </th>
                                                                        <th>
                                                                            Sesiones Prácticas: {{ $un['total_practica'] ?? 0 }}
                                                                        </th>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                            <tr>
                                                                @if($estado_pdf != 2)
                                                                <th style="text-align: right;">
                                                                    <a type="button" data-toggle="tooltip"
                                                                       title="Agregar sesión"
                                                                       href="{{ route('editPlaneacion', [$datos_materia_docente[0]->id_temario, $unidad->id_unidad, $datos_materia_docente[0]->grupo, $planEncabezado[0]->id_encabezado]) }}"
                                                                       class="btn btn-info btn-icon-split">
                                                                        <span class="icon text-white-50">
                                                                              <i class="fas fa-plus-circle"></i>
                                                                        </span>
                                                                        <span class="text">Agregar sesión</span>
                                                                    </a>
                                                                </th>
                                                                <th>
                                                                    @if(!$fecha_eva->contains("id_unidad",$unidad->id_unidad))
                                                                        <div style="text-align: center;">
                                                                            <a type="button" data-toggle="tooltip"
                                                                               href="{{ route('CreateFechaEva', [$unidad->id_unidad, $datos_materia_docente[0]->grupo, $planEncabezado[0]->id_encabezado]) }}"
                                                                               class="btn btn-info btn-icon-split">
                                                                                <span class="icon text-white-50">
                                                                                    <i class="fas fa-plus-circle"></i>
                                                                                </span>
                                                                                <span class="text">Agregar evaluación</span>
                                                                            </a>
                                                                        </div>
                                                                    @else
                                                                        @php
                                                                        $f=$fecha_eva->firstWhere("id_unidad",$unidad->id_unidad);
                                                                        @endphp
                                                                            <table>
                                                                                <tr>

                                                                                    <td>
                                                                                        <div style="text-align: center;">
                                                                                            <a type="button" data-toggle="tooltip"
                                                                                               href="{{ route('ControlAdmin.edit', $f->id_control_admin) }}"
                                                                                               class="btn btn-info btn-icon-split">
                                                                                    <span class="icon text-white-50">
                                                                                       <i class="fas fa-plus-circle"></i>
                                                                                    </span>
                                                                                                <span class="text">Editar evaluación</span>
                                                                                            </a>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div style="text-align: center;">
                                                                                            <form action="{{route('ControlAdmin.destroy', $f->id_control_admin) }}" method="post">
                                                                                                @csrf
                                                                                                @method("DELETE")
                                                                                                <button  data-toggle="tooltip"
                                                                                                         class="btn btn-danger btn-icon-split">
                                                                                    <span class="icon text-white-50">
                                                                                       <i class="fas fa-trash"></i>
                                                                                    </span>
                                                                                                    <span class="text">Eliminar evaluación</span>
                                                                                                </button>
                                                                                            </form>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            </table>

                                                                    @endif
                                                                </th>
                                                                @endif
                                                            </tr>
                                                            </thead>
                                                        </table>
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

                                                            @if($loop->index == 1)
                                                                {{--@dd($subtemasAgrupados)--}}
                                                            @endif

                                                            @foreach($subtemasAgrupados as $subtema => $sesionesPorSubtema)
                                                                <tr>
                                                                    {{-- Primera columna: Número de sesión y fecha (solo en la primera fila del grupo) --}}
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

                                                                    {{-- Tercera columna: Producto (solo en la primera fila del grupo) --}}
                                                                    @if ($loop->first)
                                                                        <td rowspan="{{ $totalSubtemas }}" style="word-wrap: break-word; border: 1px solid #ddd;">
                                                                            {!! $productosUnicos->isNotEmpty() ? $productosUnicos->implode('<br>') : 'Sin Productos' !!}
                                                                        </td>
                                                                    @endif

                                                                    {{-- Columna de Estrategia --}}
                                                                    @if ($loop->first)
                                                                        <td rowspan="{{ $totalSubtemas }}" style="word-wrap: break-word; border: 1px solid #ddd;">
                                                                            {!! $estrategiasUnicas->isNotEmpty() ? $estrategiasUnicas->implode('<br>') : 'Sin Estrategia' !!}
                                                                        </td>
                                                                    @endif


                                                                    {{-- Quinta columna: Acciones (solo en la primera fila del grupo) --}}
                                                                    @if ($loop->first)
                                                                        @if($estado_pdf != 2)
                                                                        <td rowspan="{{ $totalSubtemas }}" style="border: 1px solid #ddd;">
                                                                            <form action="{{ route('eliminar-sesion', $sesiones->first()->id_secuencia) }}" method="POST">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" data-toggle="tooltip" title="Eliminar Sesión" class="btn" onclick="confirmDeletion(event)">
                                                                                    <i class="fas fa-trash"></i>
                                                                                </button>
                                                                            </form>
                                                                            <form
                                                                                action="{{ route('updatePlaneacion', [$datos_materia_docente[0]->id_temario, $unidad->id_unidad, $datos_materia_docente[0]->grupo, $planEncabezado[0]->id_encabezado, $sesiones->first()->id_secuencia]) }}"
                                                                                method="POST"
                                                                                style="display: inline;">
                                                                                @csrf
                                                                                <button type="submit"
                                                                                        class="btn btn-info btn-icon-split"
                                                                                        data-toggle="tooltip"
                                                                                        title="Editar sesión">
                                                                                    <span class="icon text-white-50"><i class="fas fa-edit"></i></span>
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

                                                        {{-- Mensaje si no hay sesiones --}}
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
                                                            $factores = $eje->getFactoresEjes($unidad->id_unidad, $eje->id, $planEncabezado[0]->id_encabezado);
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
                                                                    UNIDAD {{$unidad->numero}}</th>
                                                                <td>
                                                                    <form id="eliminarSistemaEvaluacionForm"
                                                                          action="{{ route('eliminarSistemaEvaluacion') }}"
                                                                          method="POST" style="display: inline;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <input type="hidden" name="id_unidad" value="{{ $unidad->id_unidad }}">
                                                                        <input type="hidden" name="id_encabezado" value="{{ $planEncabezado[0]->id_encabezado }}">
                                                                        <button data-toggle="tooltip" data-placement="left"
                                                                                title="Eliminar sistema" type="button"
                                                                                class="btn btn-danger btn-sm"
                                                                                style="margin-left: 10px"
                                                                                onclick="confirmDeletion(event)">
                                                                            <i class="fas fa-trash-alt"></i>
                                                                        </button>
                                                                        <a data-toggle="tooltip" data-target="modalcriteriosedit" data-placement="bottom" title="Editar evaluación"
                                                                           href="{{ route('plan-sec-did.edit', [$unidad->id_unidad, $datos_materia_docente[0]->grupo, $planEncabezado[0]->id_encabezado]) }}"
                                                                           class="btn btn-sm btn-success">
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
                                                                    $factores = $eje->getFactoresEjes($unidad->id_unidad, $eje->id, $planEncabezado[0]->id_encabezado);
                                                                    $aux = count($factores);
                                                                @endphp
                                                                <tr class="borde"
                                                                    style="text-align: center; background-color: #D9D9D9;">
                                                                    <th class="borde" {{$aux > 0 ? "rowspan=" . $aux : ""}}>{{$eje->descripcion}}</th>
                                                                    @foreach($factores as $factor)
                                                                        @if($loop->index == 0)
                                                                            <th class="borde"
                                                                                style="background-color: white">{{$factor->desc_factor}}</th>
                                                                            <th class="borde"
                                                                                style="background-color: white">{{$factor->ponderacion}}
                                                                                %
                                                                            </th>
                                                                </tr>
                                                                @else
                                                                    <tr class="borde" style="text-align: center">
                                                                        <th class="borde"
                                                                            style="background-color: white">{{$factor->desc_factor}}</th>
                                                                        <th class="borde"
                                                                            style="background-color: white">{{$factor->ponderacion}}
                                                                            %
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
                                                                <th class="borde" style="background-color:#D9D9D9"
                                                                    colspan="2">TOTAL:
                                                                </th>
                                                                <th class="borde" colspan="1"
                                                                    style="background-color: #D9D9D9">{{$total}}%
                                                                </th>
                                                            </tr>
                                                        </table>
                                                    @endif
                                                </div>
                                                <div style="text-align: center; padding: 10px;">
                                                    @if($total == 0)
                                                        <div style="display: inline-block; margin-right: 10px;">
                                                            <a type="button" data-toggle="tooltip" data-target="criterios"
                                                               href="{{ route('createSisEva', [$unidad->id_unidad, $datos_materia_docente[0]->grupo, $id_temario, $planEncabezado[0]->id_encabezado]) }}"
                                                               class="btn btn-info btn-icon-split">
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
                                                               class="btn btn-info btn-icon-split">
                                                            <span class="icon text-white-50">
                                                                <i class="fas fa-plus-circle"></i>
                                                            </span>
                                                                <span class="text">Agregar Proyecto y/o práctica</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                        @foreach($fecha_eva as $index => $fecha_e)
                                                            @if($fecha_eva->contains("id_unidad",$unidad->id_unidad))
                                                                @if($fecha_e->id_unidad == $unidad->id_unidad && $fecha_e->habilitado != 1)
                                                                <form action="{{ route('habilitarPlanearEva', $fecha_e->id_control_admin) }}"
                                                                      method="POST"
                                                                      style="display: inline-block;"
                                                                      data-toggle="tooltip">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button type="submit" class="btn btn-info btn-icon-split ml-2">
                                                                        <span class="icon text-white-50">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                                                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                                                            </svg>
                                                                        </span>
                                                                        <span class="text">Planear en Evaluación y Realimentación</span>
                                                                    </button>
                                                                </form>
                                                                @endif
                                                            @endif
                                                        @endforeach

                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                            </div>
                            @if( count($pp) > 0)
                                <div style="padding: 20px;">
                                    <table class="borde">
                                        <tr class="borde">
                                            <th class="borde" colspan="6"
                                                style="text-align: center; background-color: #A6A6A6;">PLANEACIÓN DE PROYECTOS
                                                Y/O PRÁCTICAS
                                            </th>
                                        </tr>
                                        <tr class="borde" style="text-align: center;">
                                            <td style="background-color: #D9D9D9;" class="borde" width="10%">No. de Proyecto
                                                /Práctica
                                            </td>
                                            <td style="background-color: #D9D9D9;" class="borde" width="25%">Unidad</td>
                                            <td style="background-color: #D9D9D9;" class="borde" width="25%">Nombre del proyecto
                                                /práctica:
                                            </td>
                                            <td style="background-color: #D9D9D9;" class="borde" width="50%">Competencia</td>
                                            <td style="background-color: #D9D9D9;" class="borde" width="50%">Acciones</td>
                                        </tr>

                                        @foreach($pp as $pu)
                                            @foreach($pu as $p)

                                                <tr class="borde" style="text-align: center">
                                                    <td style="text-align: center;" class="borde">{{$num_pp = $num_pp + 1}}</td>
                                                    <td style="padding-left: 30px; text-align: center;"
                                                        class="borde">{{$p->numero}}</td>
                                                    <td style="padding-left: 30px; text-align: center;"
                                                        class="borde">{{$p->Descripcion_p}}</td>
                                                    <td style="text-align: justify; padding: 10px;"
                                                        class="borde">{{$p->competenciaU}}</td>
                                                    <td>
                                                        <form method="POST"
                                                              action="{{route('ProyectoPractica.destroy',$p->id_plan_proyecto_practica)}}">
                                                            @csrf
                                                            @method('delete')
                                                            <div class="btn-group" role="group" aria-label="Acciones">
                                                                <form method="POST"
                                                                      action="{{ route('ProyectoPractica.destroy', $p->id_plan_proyecto_practica) }}">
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
                                                                   class="btn btn-primary btn-sm"
                                                                   data-toggle="modal"
                                                                   data-target="#editPlanModal"
                                                                   data-id="{{ $p->id_plan_proyecto_practica }}"
                                                                   data-unidad="{{ $p->id_unidad }}"
                                                                   data-grupo="{{ $p->grupo }}"
                                                                   data-descripcion="{{ $p->Descripcion_p }}"
                                                                   data-placement="left"
                                                                   title="Editar proyecto/practica">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>

                                                            </div>

                                                        </form>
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
                                                <td style="width: 25%; height: 22px;text-align: center">{{ App\Helpers\NumberHelper::romanNumeral($x->numero) }}
                                                    - {{$x->nombre}}
                                                </td>
                                                <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_evaluacion}}</td>
                                                <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_revision}}</td>
                                                <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_entrega}}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                            @if (!($num_ses === count($fechas_para_planear)) )
                                <div style="padding: 20px; text-align: center; display: flex; justify-content: center; gap: 20px;">
                                    @if($estado_pdf == 0 || $estado_pdf == 3)
                                        <form action="{{ route('enviarpdf', ['id_materia' => $datos_materia_docente[0]->id_temario, 'grupoID' => $datos_materia_docente[0]->grupo]) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="id_encabezado" value="{{$datos_materia_docente[0]->id_encabezado}}">
                                            <button type="submit" class="btn btn-info btn-icon-split" data-toggle="tooltip" title="Imprimir planeación a revisión" style="border-radius: 8px; padding: 10px 20px; font-size: 16px;">
                                                <i class="fas fa-paper-plane"></i>
                                                <span class="text">Enviar Planeación</span>
                                            </button>
                                        </form>
                                    @endif
{{--@dd($datos_materia_docente[0]->id_temario /*1953*/, $datos_materia_docente[0]->id_encabezado /*717*/)--}}
                                    @if($estado_pdf == 2)
                                        <form action="{{ route('generatePdf', ['id_materia' => $datos_materia_docente[0]->id_temario, 'grupoID' => $datos_materia_docente[0]->id_encabezado]) }}" method="GET" target="_blank" style="display: inline;">
                                            @csrf
                                            <input type="hidden" name="id_encabezado" value="{{$datos_materia_docente[0]->id_encabezado}}">

                                            <button type="submit" class="btn btn-warning btn-icon-split" style="border-radius: 8px; padding: 10px 20px; font-size: 16px;">
                                                <i class="fas fa-print"></i>
                                                Imprimir Planeación
                                            </button>
                                        </form>
                                    @endif

                                    {{--
                                       <a type="button" data-toggle="tooltip" title="Gestionar Planeación de {{ $nombre_materia }}" href="{{ url('ver_pdf', [$id_materia, $grupoE]) }}" class="btn btn-warning btn-icon-split" style="border-radius: 8px; padding: 10px 20px; font-size: 16px;">
                                        <i class="fas fa-print"></i>
                                        <span class="text">Imprimir Planeación</span>
                                       </a>
                                    --}}

                                    @if($estado_pdf == 3)
                                        <a type="button" data-toggle="tooltip" title="Ver Comentarios de {{ $nombre_materia }}" href="javascript:void(0);" data-target="#modalComentarios{{ $id_materia }}-{{ $grupoE }}" onclick="loadComentarios({{ $id_materia }}, {{ $grupoE }})" class="btn btn-info btn-icon-split" style="border-radius: 8px; padding: 10px 20px; font-size: 16px;">
                                            <i class="fas fa-comments"></i>
                                            <span class="text">Ver Comentarios</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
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


        <!-- Modal para Ver Comentarios -->
        <div class="modal fade" id="modalComentarios{{ $id_materia }}-{{ $grupoE }}" tabindex="-1" aria-labelledby="modalComentariosLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalComentariosLabel">Comentarios para {{ $nombre_materia }} - Grupo {{ $grupoE }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Los comentarios se cargarán aquí -->
                        <div id="comentariosContent{{ $id_materia }}-{{ $grupoE }}">
                            <!-- Comentarios se cargarán dinámicamente aquí -->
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
                // Realizar una solicitud AJAX para obtener los comentarios
                $.ajax({
                    url: '/ver_comentarios/' + id_materia + '/' + grupo, // Ruta para obtener los comentarios
                    method: 'GET',
                    success: function(response) {
                        // Si la solicitud es exitosa, cargar los comentarios en el modal
                        $('#comentariosContent' + id_materia + '-' + grupo).html(response.comentarios);
                        $('#modalComentarios' + id_materia + '-' + grupo).modal('show'); // Mostrar el modal
                    },
                    error: function() {
                        alert('Hubo un error al cargar los comentarios.');
                    }
                });
            }


            function confirmDeletion(event) {
                event.preventDefault(); // Evita que el botón realice su acción predeterminada
                const form = event.target.closest('form'); // Obtiene el formulario más cercano
                const url = form.action; // Obtiene la URL del formulario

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
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            }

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
