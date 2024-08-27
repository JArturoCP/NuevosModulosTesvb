@extends('layouts.template')
@section('content')
    <style type="text/css">
        .borde {
            border: 1px solid black;
        }
    </style>

    @php
        $num_ses = 0;
        $num_pp = 0;
        $hrs_teo = 0;
        $hrs_practica = 0;
        $fechas_no_laborales = $fechas_no_laborales? $fechas_no_laborales:array();
    @endphp

    <span class="badge badge-pill badge-primary" style="float: right;margin-top: -35px; background: #43a1d2;">
    <label>{{$vista_docente[0]->nombre}}</label>
    {{$vista_docente[0]->periodo}}
</span>
    <div class="w3-card-4 " style="max-width: 100rem;">
        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color:white;font-size: 1.75rem;">PLANEACION DE {{$datos_materia_docente[0]->materia}}</h1>
        </header>
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <h4 class="alert-heading">Error al tratar de dar de alta una sesion!</h4>
                <p> Verifique que al menos un elemento de cada categoria sea seleccionado.</p>
            </div>
        @endif
        @if (count($fechas_no_laborales)==0)
            <div class="alert alert-danger alert-dismissible">
                <h4 class="alert-heading">Error no existen fechas no laborales!</h4>
                <p>Al menos debe de registrar una fecha</p>
            </div>
        @endif

        @if($fechas_no_laborales && count($fechas_no_laborales) > 0)
        <div class="w3-container">
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th scope="col" colspan="2">Materia</th>
                        <td>{{$datos_materia_docente[0]->materia}}</td>
                        <th scope="col" colspan="2">Grupo</th>
                        <td>{{$datos_materia_docente[0]->grupo}} </td>
                    </tr>
                    <tbody>
                    <tr>
                        <th scope="row">Competencia</th>
                        <td colspan="5">{{$datos_materia_docente[0]->competencia_d}}</td>
                    </tr>
                    <tr>
                        @if(sizeof($fechas_no_laborales) >0)
                            <th scope="row">Número de Sesiones de la asignatura</th>
                            <td>{{count($fechas_no_laborales)}}</td>
                            <th scope="row">Fecha de Inicio de la primera sesión de clases</th>
                            <td> {{$fechas_no_laborales[0]}} </td>
                            <th scope="row">Fecha de Término de la última sesión de clases</th>
                            <td>{{$fechas_no_laborales[count($fechas_no_laborales) - 1]}}</td>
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
                <div>
                    <table class="table table-bordered">
                        <tr>
                            <th colspan="9" class="borde" style="text-align: center;background-color: #D9D9D9">Analisis
                                de Contexto.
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
                                            <button type="button" class="btn btn-success" title="Escribir"
                                                    data-toggle="modal" data-target="#myModalD">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-success" title="Editar"
                                                    data-toggle="modal" data-target="#modalEditarDescripcion">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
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
                            <th colspan="2">Resultados y análisis de la evaluación diagnóstica:</th>
                            <td colspan="8">
                                @if ($descripciondiagnostico)
                                    {{$descripciondiagnostico->descripcion}}
                                    <button type="button" class="btn btn-sm btn-success" title="Editar"
                                            data-toggle="modal" data-target="#modalEditarDiagnostico">
                                        <i class="far fa-edit"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-success" title="Guardar" data-toggle="modal"
                                            data-target="#modalGuardarDiagnostico">
                                        <i class="fas fa-plus"></i> Registrar Descripción
                                    </button>
                                @endif
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <div>
                        <div class="accordion" id="accordionExample" class="nav-link collapsed">
                            @foreach($subtemas as $key=>$subtema)
                                <div class="accordion-item">
                                    <div class="card-header" id="headingOne">
                                        <h5 class="mb-0">
                                            <button class="btn" type="button" data-toggle="collapse"
                                                    style="width: 100%; text-align: left;"
                                                    data-target="#collapse{{$subtema[0]->id_unidad}}"
                                                    aria-expanded="true"
                                                    aria-controls="collapseOne">
                                                Unidad {{$subtema[0]->numero}}: "{{$subtema[0]->nombre}}"

                                            </button>
                                        </h5>
                                    </div>
                                    <div id="collapse{{$subtema[0]->id_unidad}}" class="accordion-collapse collapse"
                                         aria-labelledby="headingOne"
                                         data-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="card shadow mb-4">
                                                <div>
                                                    <table class="table">
                                                        <thead>
                                                        <tr>
                                                            @if (isset($sesion[$subtema[0]->numero]))
                                                                <th>
                                                                    hrs
                                                                    Practicas: {{$sesion[$subtema[0]->numero]['total_p']}}
                                                                </th>
                                                                <th>
                                                                    hrs
                                                                    Teoricas: {{$sesion[$subtema[0]->numero]['total_t']}}
                                                                </th>
                                                            @else
                                                                <th>
                                                                    hrs Practicas:
                                                                </th>
                                                                <th>
                                                                    hrs Teoricas:
                                                                </th>
                                                            @endif

                                                            <th style="text-align: right;">
                                                                <a type="button" data-toggle="tooltip"
                                                                   title="Agregar sesion"
                                                                   href="{{route('editPlaneacion',[$datos_materia_docente[0]->id_temario, $subtema[0]->id_unidad,
                                                                   $datos_materia_docente[0]->grupo])}}"
                                                                   class="btn btn-info btn-icon-split">
                                                                    <span class="icon text-white-50">
                                                                        <i class="fas fa-plus-circle"></i>
                                                                    </span>
                                                                    <span class="text">Agregar sesion</span>
                                                                </a>
                                                            </th>
                                                            <th>
                                                                @if(!(isset($fecha_eva[$subtema[0]->id_unidad]) && count($fecha_eva) > 0))
                                                                    <div style="text-align: center;">
                                                                        <a type="button" data-toggle="tooltip"
                                                                           href="{{route('CreateFechaEva',[$subtema[0]->id_unidad,$datos_materia_docente[0]->grupo])}}"
                                                                           class="btn btn-info btn-icon-split">
                                                                            <span class="icon text-white-50">
                                                                                <i class="fas fa-plus-circle"></i>
                                                                            </span>
                                                                            <span class="text">Agregar evaluacion</span>
                                                                        </a>
                                                                    </div>
                                                                @else
                                                                    @foreach($fecha_eva[$subtema[0]->id_unidad] as $f)
                                                                        <div style="text-align: center;">
                                                                            <a type="button" data-toggle="tooltip"
                                                                               href="{{route('ControlAdmin.edit',$f->id_control_admin)}}"
                                                                               class="btn btn-info btn-icon-split">
                                                                                <span class="icon text-white-50">
                                                                                    <i class="fas fa-plus-circle"></i>
                                                                                </span>
                                                                                <span class="text">Editar evaluación</span>
                                                                            </a>
                                                                        </div>
                                                                    @endforeach
                                                                @endif
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                                <table class="table" style="table-layout: fixed;">
                                                    <thead>
                                                    <tr>
                                                        <th># sesion</th>
                                                        <th>Fecha sesion</th>
                                                        <th>Tema</th>
                                                        <th>Estrategia</th>
                                                        <th>Producto</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($fechas_sesion as $k => $ses)

                                                        @foreach($ses as $key => $s)

                                                            @if($subtema[0]->numero == $s->unidad)

                                                                <tr>
                                                                    <td style="word-wrap:break-word">{{$num_ses=$num_ses + 1}}</td>
                                                                    <td style="word-wrap:break-word">{{$s->fecha_sesion}}</td>
                                                                    <td style="word-wrap:break-word">
                                                                        @foreach($subtemas_sesion[$s->unidad] as $sub)
                                                                            @if($sub->unidad == $subtema[0]->numero && $sub->fecha_sesion == $s->fecha_sesion)
                                                                                <li> {{$sub->subtema}}</li>
                                                                            @endif
                                                                        @endforeach

                                                                    </td>
                                                                    <td style="word-wrap:break-word">
                                                                        @foreach($estrategias_sesion[$s->unidad] as $est)

                                                                            @if($est->unidad == $subtema[0]->numero && $est->fecha_sesion == $s->fecha_sesion)

                                                                                <li>{{$est->estrategias}}</li>
                                                                            @endif
                                                                        @endforeach
                                                                    </td>
                                                                    <td style="word-wrap:break-word">
                                                                        @foreach($productos_sesion[$s->unidad] as $prod)
                                                                            @if($prod->unidad == $subtema[0]->numero && $prod->fecha_sesion == $s->fecha_sesion)
                                                                                <li>{{$prod->producto}}</li>
                                                                            @endif
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        <form
                                                                                action="{{route('plan-sec-did.destroy', $s->id_secuencia)}}"
                                                                                method="POST">
                                                                            @csrf
                                                                            @method('DELETE')

                                                                            <button type="submit" data-toggle="tooltip"
                                                                                    title="Eliminar Subtema"
                                                                                    class="btn"
                                                                                    onclick="return confirm('desea elimniarlo?')">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                    @if(isset($fecha_eva[$subtema[0]->id_unidad]) && count($fecha_eva) > 0)
                                                        <tr>
                                                            @foreach($fecha_eva[$subtema[0]->id_unidad] as $f)
                                                                <td style="word-wrap:break-word">{{$num_ses=$num_ses + 1}}</td>
                                                                <td style="word-wrap:break-word">{{$f->fecha_evaluacion}}</td>
                                                                <td colspan="3">Evaluación</td>
                                                                <td>
                                                                    <form
                                                                            action="{{route('ControlAdmin.destroy', $f->id_control_admin)}}"
                                                                            method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" data-toggle="tooltip"
                                                                                title="Eliminar Evaluacion"
                                                                                class="btn"
                                                                                onclick="return confirm('¿desea eliminarlo?')">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endif
                                                    </tbody>
                                                </table>

                                                @php $total = 0; @endphp
                                                @foreach($ejes as $eje)
                                                    @php
                                                        $factores = $eje->getFactoresEjes($subtema[0]->id_unidad, $eje->id, $planEncabezado[0]->id_encabezado);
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
                                                                UNIDAD {{$subtema[0]->numero}}</th>
                                                            <td>
                                                                <form id="eliminarSistemaEvaluacionForm"
                                                                      action="{{ route('eliminarSistemaEvaluacion') }}"
                                                                      method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <input type="hidden" name="id_unidad"
                                                                           value="{{ $subtema[0]->id_unidad }}">
                                                                    <input type="hidden" name="id_encabezado"
                                                                           value="{{ $planEncabezado[0]->id_encabezado }}">
                                                                    <button data-toggle="tooltip" data-placement="left"
                                                                            title="Eliminar sistema" type="button"
                                                                            class="btn btn-danger btn-sm"
                                                                            style="margin-left: 10px"
                                                                            onclick="confirmarEliminacion(event)">
                                                                        <i class="fas fa-trash-alt"></i>
                                                                    </button>
                                                                    <a data-toggle="tooltip" data-placement="bottom"
                                                                       title="Editar evaluación" type="button"
                                                                       href="{{ route('createSisEva', [$subtema[0]->id_unidad, $datos_materia_docente[0]->grupo]) }}"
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
                                                                $factores = $eje->getFactoresEjes($subtema[0]->id_unidad, $eje->id, $planEncabezado[0]->id_encabezado);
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
                                                @if($total==0)
                                                    <div style="display: inline-block; margin-right: 10px;">
                                                        <a type="button" data-toggle="tooltip"
                                                           href="{{ route('createSisEva', [$subtema[0]->id_unidad, $datos_materia_docente[0]->grupo]) }}"
                                                           class="btn btn-info btn-icon-split">
                                                            <span class="icon text-white-50">
                                                                <i class="fas fa-plus-circle"></i>
                                                            </span>
                                                            <span class="text">Agregar criterios de evaluación</span>
                                                        </a>
                                                    </div>
                                                @endif

                                                @if(!(isset($pp[$subtema[0]->id_unidad]) && count($pp) > 0))
                                                    <div style="display: inline-block;">
                                                        <a type="button" data-toggle="tooltip"
                                                           href="{{ route('ProyectoPractica.create').'/?unidad='.$subtema[0]->id_unidad . '&grupo='.$datos_materia_docente[0]->grupo }}"
                                                           class="btn btn-info btn-icon-split">
                                                            <span class="icon text-white-50">
                                                                <i class="fas fa-plus-circle"></i>
                                                            </span>
                                                            <span class="text">Agregar Proyecto y/o práctica</span>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>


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
                                                                    class="btn btn-danger btn-sm">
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
                                @foreach($fecha_eva as $fe)
                                    @foreach($fe as $x)
                                        <tr style="height: 22px;">
                                            <td style="width: 25%; height: 22px;text-align: center">{{ App\Helpers\NumberHelper::romanNumeral($x->numero) }}
                                                - {{$x->nombre}}
                                            </td>
                                            <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_evaluacion}}</td>
                                            <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_revision}}</td>
                                            <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_entrega}}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                @if (!($num_ses === count($fechas_no_laborales)) )
                        <div style="padding: 20px; text-align: center;">
                            <a type="button" target="_blank" data-toggle="tooltip"
                               title="Imprimir planeación a revisión"
                               href="{{route('downloadPdf',[$datos_materia_docente[0]->id_temario, $datos_materia_docente[0]->grupo])}}"
                               class="btn btn-info btn-icon-split">
                                <span class="text">Imprimir Planeación</span>
                            </a>
                        </div>
                        {{-- expr --}}
                    @endif
                </div>
            </div>
        </div>
        @endif
        <script>
            function confirmarEliminacion(event) {
                event.preventDefault(); // Previene el envío del formulario
                swal({
                    title: "¿Estás seguro de que quieres eliminar estos registros?",
                    text: "Esta acción no se puede deshacer.",
                    icon: "warning",
                    buttons: ["Cancelar", "Eliminar"],
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        // Muestra un toast antes de enviar el formulario
                        swal({
                            title: "Eliminando...",
                            text: "Por favor, espera mientras se eliminan los registros.",
                            icon: "info",
                            buttons: false,
                            timer: 2000, // Puedes ajustar el tiempo
                        }).then(() => {
                            document.getElementById('eliminarSistemaEvaluacionForm').submit(); // Envía el formulario
                        });
                    } else {
                        swal("Acción cancelada", "Los registros no han sido eliminados", "info");
                    }
                });
            }
        </script>



    @include('planeaciones.vista_docente.modal_discapacidad')
    @include('planeaciones.vista_docente.modal_editar_discapacidad')
    @include('planeaciones.vista_docente.modal_fechas_disp')
    @include('planeaciones.vista_docente.modal_sistema_evaluacion')
    @include('planeaciones.vista_docente.modal_fechas_eva')
    @include('planeaciones.vista_docente.modal_proyecto_practica')
    @include('planeaciones.vista_docente.modal_edit_fechas_eva')
    @include('planeaciones.vista_docente.modal_guardar_diagnostico')
    @include('planeaciones.vista_docente.modal_editar_diagnostico')
    @include('planeaciones.vista_docente.editproyectopractica')
@endsection
