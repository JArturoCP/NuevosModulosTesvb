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
                            <td>{{$fechas_no_laborales[34]}}</td>

                        @endif
                    </tr>
                    <tr>
                        <th scope="row" colspan="6">Referencias</th>
                    </tr>
                    <tr>
                        <td colspan="6">{{$datos_materia_docente[0]->fuentes_i}}

                        </td>
                    </tr>
                    </tbody>
                </table>
                <div>
                    {{--
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th scope="col" style="text-align: center">Fecha Laboral Disponible</th>
                            <th scope="col">Acciones</th>
                        </tr>
                        </thead>
                        @foreach($fechas_no_laborales as $fecha_no_laboral)
                            <tbody>
                            <tr>
                                <td style="text-align: center">{{$fecha_no_laboral}}</td>
                                <td>
                                    <a type="button" data-toggle="tooltip"
                                       title="Agrega Subtemas para el dia {{$fecha_no_laboral}}"

                                       href="{{route('planeacion.edit',$datos_materia_docente[0]->id_temario) }}"
                                       class="btn">
                                        <i class="fas fa-book-open"></i>
                                    </a>
                                </td>
                            </tr>
                            </tbody>
                        @endforeach
                    </table>
                    --}}

                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                        Llenar datos
                    </button>
                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header" style="background-color: navy; color: white;">
                                    <h4 class="modal-title" id="myModalLabel">Llenar datos</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body" style="background-color: white;">
                                    <form>
                                        <div class="form-group">
                                            <label for="numero_estudiantes">Numero Estudiantes</label>
                                            <input type="text" class="form-control" id="numero_estudiantes">
                                        </div>
                                        <div class="form-group">
                                            <label for="hombres">Hombres</label>
                                            <input type="text" class="form-control" id="hombres">
                                        </div>
                                        <div class="form-group">
                                            <label for="mujeres">Mujeres</label>
                                            <input type="text" class="form-control" id="mujeres">
                                        </div>
                                        <div class="form-group">
                                            <label for="indice_aprovechamiento">Indice de aprovechamiento</label>
                                            <input type="text" class="form-control" id="indice_aprovechamiento">
                                        </div>
                                        <div class="form-group">
                                            <label for="estudiantes_repeticion">Estudiantes en curso de repetición</label>
                                            <input type="text" class="form-control" id="estudiantes_repeticion">
                                        </div>
                                        <div class="form-group">
                                            <label for="estudiantes_especial">Estudiantes en curso especial</label>
                                            <input type="text" class="form-control" id="estudiantes_especial">
                                        </div>
                                        <div class="form-group">
                                            <label for="resultados_evaluacion">Resultados y Análisis de la Evaluación Diagnóstica</label>
                                            <input type="text" class="form-control" id="resultados_evaluacion">
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                    <button type="button" class="btn btn-primary" onclick="agregarDatos()">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Tabla donde se mostrarán los datos -->
                    <table class="table table-bordered">
                        <tr>
                            <th colspan="9" class="borde" style="text-align: center">Analisis de Contexto.</th>
                        </tr>
                        <tbody>
                        <tr>
                            <th scope="row">Numero Estudiantes</th>
                            <td colspan="4" id="mostrar_numero_estudiantes"></td>
                            <th scope="row">Hombres</th>
                            <td id="mostrar_hombres"></td>
                            <th scope="row">Mujeres</th>
                            <td id="mostrar_mujeres"></td>
                        </tr>
                        <tr>
                            <th scope="row">Indice de aprovechamiento de asignaturas por grupo del periodo anterior o puntaje del examen de ingreso</th>
                            <td colspan="9" id="mostrar_indice_aprovechamiento"></td>
                        </tr>
                        <tr>
                            <th scope="row">Numero de Estudiantes en curso de repetición</th>
                            <td colspan="4" id="mostrar_estudiantes_repeticion"></td>
                            <th scope="row">Numero de estudiantes en curso especial</th>
                            <td colspan="4" id="mostrar_estudiantes_especial"></td>
                        </tr>
                        <tr>
                            <th scope="row">Resultados y Analisis de la Evaluacion Diagnostica</th>
                            <td colspan="4" id="mostrar_resultados_evaluacion"></td>
                        </tr>
                        </tbody>
                    </table>
                            <div>
                    <div class="accordion" id="accordionExample"  class="nav-link collapsed">
                        @foreach($subtemas as $key=>$subtema)
                            <div class="accordion-item">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn"  type="button" data-toggle="collapse" style="width: 100%; text-align: left;"
                                                data-target="#collapse{{$subtema[0]->id_unidad}}" aria-expanded="true"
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
                                                              hrs Practicas: {{$sesion[$subtema[0]->numero]['total_p']}}
                                                          </th>
                                                          <th>
                                                              hrs Teoricas: {{$sesion[$subtema[0]->numero]['total_t']}}
                                                          </th>
                                                        @else
                                                            <th>
                                                                hrs Practicas:
                                                            </th>
                                                            <th>
                                                                hrs Teoricas:
                                                            </th>
                                                        @endif

                                                          <th style="text-align: right; ">
                                                                <a type="button" data-toggle="tooltip" title="Agregar sesion"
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
                                                                    <div style="text-align: center;" >
                                                                        <a  type="button" data-toggle="tooltip"
                                                                           href="{{route('CreateFechaEva',[$subtema[0]->id_unidad,$datos_materia_docente[0]->grupo])}}"
                                                                           class="btn btn-info btn-icon-split">
                                                                            <span  class="icon text-white-50">
                                                                                <i  class="fas fa-plus-circle"></i>
                                                                            </span>
                                                                            <span  class="text">Agregar evaluacion</span>
                                                                        </a>
                                                                    </div>
                                                                @else
                                                                     @foreach($fecha_eva[$subtema[0]->id_unidad] as $f)
                                                                        <div style="text-align: center;" >
                                                                            <a  type="button" data-toggle="tooltip"
                                                                               href="{{route('ControlAdmin.edit',$f->id_control_admin)}}"
                                                                               class="btn btn-info btn-icon-split">
                                                                                <span  class="icon text-white-50">
                                                                                    <i  class="fas fa-plus-circle"></i>
                                                                                </span>
                                                                                <span  class="text">Editar evaluación</span>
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
                                                                                onclick="return confirm('desea elimniarlo?')">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endif

                                                </tbody>
                                            </table>
                                            @if(count($contenido) > 0 && isset($contenido[$subtema[0]->id_unidad]))
                                                <table class="borde">
                                                    <tr class="borde">
                                                        <th colspan="6" class="borde" style="text-align: center; background-color: #A6A6A6;">SISTEMA DE EVALUACIÓN</th>
                                                        <a data-toggle="tooltip" data-placement="bottom"
                                                           title="Editar evaluacion"
                                                           type="button"
                                                           href="{{route('createSisEva',[$subtema[0]->id_unidad,$datos_materia_docente[0]->grupo])}}"
                                                           class="btn btn-sm btn-success"><i class="far fa-edit"></i>
                                                        </a>
                                                    </tr>
                                                    <tr class="borde" style="text-align: center; background-color: #A6A6A6; ">
                                                        <th class="borde" colspan="5">Criterios de evaluación</th>
                                                        <th class="borde" width="10%">Ponderación</th>
                                                    </tr>
                                                    <tr class="borde" style="text-align: center; background-color: #D9D9D9; ">
                                                        <td class="borde" width="25%">Unidad</td>
                                                        <td class="borde">Ser</td>
                                                        <td class="borde">Conocer</td>
                                                        <td class="borde">Hacer</td>
                                                        <td class="borde">Convivir</td>
                                                        <td class="borde" style="text-align: center;">%</td>
                                                    </tr>
                                                    @foreach($contenido[$subtema[0]->id_unidad] as $c)
                                                        @if($c->id_unidad == $subtema[0]->id_unidad)
                                                            @if($c->id_unidad == $subtema[0]->id_unidad && $c->eje == 1)
                                                                <tr class="borde" style="text-align: center;">
                                                                    <td class="borde" rowspan="4" style="text-align: center;">{{$c->numero}}</td>
                                                                    <td class="borde">{{$c->factor}}</td>
                                                                    <td class="borde"></td>
                                                                    <td class="borde"></td>
                                                                    <td class="borde"></td>
                                                                    <td class="borde" style="text-align: center;">{{$c->ponderacion}}%</td>
                                                                </tr>
                                                            @endif
                                                            @if($c->id_unidad == $subtema[0]->id_unidad && $c->eje == 2)
                                                                <tr class="borde" style="text-align: center;">
                                                                    <td class="borde" style=" background-color: #D9D9D9;"></td>
                                                                    <td class="borde">{{$c->factor}}</td>
                                                                    <td class="borde"></td>
                                                                    <td class="borde"></td>
                                                                    <td class="borde" style="text-align: center;">{{$c->ponderacion}}%</td>
                                                                </tr>
                                                            @endif
                                                            @if($c->id_unidad == $subtema[0]->id_unidad && $c->eje == 3)
                                                                <tr class="borde" style="text-align: center;">
                                                                    <td class="borde" style=" background-color: #D9D9D9;"></td>
                                                                    <td class="borde"></td>
                                                                    <td class="borde">{{$c->factor}}</td>
                                                                    <td class="borde"></td>
                                                                    <td class="borde">{{$c->ponderacion}}</td>
                                                                </tr>
                                                            @endif
                                                                @if($c->id_unidad == $subtema[0]->id_unidad && $c->eje == 4)
                                                                    <tr class="borde" style="text-align: center;">
                                                                        <td class="borde"></td>
                                                                        <td class="borde"></td>
                                                                        <td class="borde"></td>
                                                                        <td class="borde">{{$c->factor}}</td>
                                                                        <td class="borde" style="text-align: center;">{{$c->ponderacion}}%</td>
                                                                    </tr>

                                                                @endif
                                                        @endif
                                                    @endforeach
                                                </table>
                                            @endif



                                        </div>
                                            @if(!(isset($pp[$subtema[0]->id_unidad]) && count($pp) > 0))
                                                <div style="text-align: center; padding: 10px;" >
                                                    <a  type="button" data-toggle="tooltip"
                                                       href="{{route('ProyectoPractica.create').'/?unidad='.$subtema[0]->id_unidad .  '& grupo='.$datos_materia_docente[0]->grupo}}"
                                                       class="btn btn-info btn-icon-split">
                                                        <span  class="icon text-white-50">
                                                            <i  class="fas fa-plus-circle"></i>
                                                        </span>
                                                        <span  class="text">Agregar Proyecto y/o practica</span>
                                                    </a>
                                                </div>
                                            @endif
                                            @if(!(count($contenido) > 0 && isset($contenido[$subtema[0]->id_unidad])) && (isset($pp[$subtema[0]->id_unidad]) && count($pp) > 0))
                                                <div style="text-align: center; padding: 10px;">
                                                    <a  type="button" data-toggle="tooltip"
                                                       href="{{route('createSisEva',[$subtema[0]->id_unidad,$datos_materia_docente[0]->grupo])}}"
                                                       class="btn btn-info btn-icon-split">
                                                        <span   class="icon text-white-50">
                                                            <i class="fas fa-plus-circle"></i>
                                                        </span>
                                                        <span class="text">Agregar sistema de evaluacion</span>
                                                    </a>
                                                </div>
                                            @endif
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
                                <th class="borde" colspan="4" style="text-align: center; background-color: #A6A6A6;">PLANEACIÓN DE PROYECTOS Y/O PRÁCTICAS</th>
                            </tr>
                            <tr class="borde" style="text-align: center;">
                                <td style="background-color: #D9D9D9;" class="borde" width="10%">No. de Proyecto /Práctica</td>
                                <td style="background-color: #D9D9D9;" class="borde" width="25%">Unidad</td>
                                <td style="background-color: #D9D9D9;" class="borde" width="25%">Descripcion de Proyecto y/0 Practica</td>
                                <td style="background-color: #D9D9D9;" class="borde" width="50%">Competencia</td>
                                <td style="background-color: #D9D9D9;" class="borde" width="50%">Acciones</td>
                            </tr>
                            @foreach($pp as $pu)
                                @foreach($pu as $p)
                                    <tr class="borde" style="text-align: center">
                                        <td style="text-align: center;" class="borde" >{{$num_pp = $num_pp + 1}}</td>
                                        <td style=" padding-left: 30px; text-align: center;" class="borde">{{$p->numero}}</td>
                                        <td style="text-align: justify; padding: 30px;" class="borde">{{$p->desc_proyecto}}</td>
                                        <td style="text-align: justify; padding: 10px;" class="borde">{{$p->competenciaU}}</td>
                                        <td>
                                            <form method="POST" action="{{route('ProyectoPractica.destroy',$p->id_plan_proyecto_practica)}}">
                                                @csrf
                                                @method('delete')
                                                <button data-toggle="tooltip" data-placement="left"
                                                        title="Eliminar proyecto/practica"
                                                        type="submit"
                                                        class="btn btn-danger btn-sm" style="margin-left: 10px">
                                                    <i class="fas fa-trash-alt">
                                                    </i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </table>
                    </div>
                @endif

                            <div style="padding: 20px;">
                                <table style="border-collapse: collapse; width: 100%; height: 154px;" border="1">
                                    <tbody>
                                    <tr style="height: 22px;">
                                        <th class="borde" colspan="4" style="text-align: center; background-color: #A6A6A6;">SECUENCIA DE CONTROL ADMINISTRATIVO</th>
                                    </tr>
                                    <tr style="height: 44px;">
                                        <th class="borde" style="width: 25%; height: 66px;background-color: #D9D9D9;text-align: center" rowspan="2">Tema<br>(Unidades)</th>
                                        <th class="borde" colspan="4" style="text-align: center; background-color: #D9D9D9;">Evaluacion</th>
                                    </tr>
                                    <tr style="height: 22px;">
                                        <td style="height: 22px; width: 24.9476%;text-align: center; background-color: #D9D9D9">Evaluación:</td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center; background-color: #D9D9D9">Realimentación de la<br>evaluación a los estudiantes:</td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center; background-color: #D9D9D9">Registro de calificaciones al<br>Sistema de Gestión Institucional:</td>
                                    </tr>
                                    @foreach($fecha_eva  as $fe)
                                        @foreach($fe as $x)
                                    <tr style="height: 22px;">
                                        <td style="width: 25%; height: 22px;text-align: center">{{ App\Helpers\NumberHelper::romanNumeral($x->numero) }} - {{$x->nombre}}</td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_evaluacion}}</td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_revision}}</td>
                                        <td style="width: 24.9476%; height: 22px;text-align: center">{{$x->fecha_entrega}}</td>
                                    </tr>
                                        @endforeach
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                @if (!($num_ses === count($fechas_no_laborales)) )
                    <div style="padding: 20px; text-align: center;">
                        <a type="button" target= "_blank" data-toggle="tooltip" title="Imprimir planeación a revisión" href="{{route('downloadPdf',[$datos_materia_docente[0]->id_temario, $datos_materia_docente[0]->grupo])}}"class="btn btn-info btn-icon-split">
                           <span class="text">Imprimir Planeación</span>
                        </a>
                    </div>
                    {{-- expr --}}
                @endif
            </div>
        </div>
    </div>
        <script>
            function agregarDatos() {
                // Obtener los valores del formulario
                var numeroEstudiantes = document.getElementById('numero_estudiantes').value;
                var hombres = document.getElementById('hombres').value;
                var mujeres = document.getElementById('mujeres').value;
                var indiceAprovechamiento = document.getElementById('indice_aprovechamiento').value;
                var estudiantesRepeticion = document.getElementById('estudiantes_repeticion').value;
                var estudiantesEspecial = document.getElementById('estudiantes_especial').value;
                var resultadosEvaluacion = document.getElementById('resultados_evaluacion').value;

                // Mostrar los valores en la tabla
                document.getElementById('mostrar_numero_estudiantes').textContent = numeroEstudiantes;
                document.getElementById('mostrar_hombres').textContent = hombres;
                document.getElementById('mostrar_mujeres').textContent = mujeres;
                document.getElementById('mostrar_indice_aprovechamiento').textContent = indiceAprovechamiento;
                document.getElementById('mostrar_estudiantes_repeticion').textContent = estudiantesRepeticion;
                document.getElementById('mostrar_estudiantes_especial').textContent = estudiantesEspecial;
                document.getElementById('mostrar_resultados_evaluacion').textContent = resultadosEvaluacion;

                // Cerrar el modal
                $('#myModal').modal('hide');
            }
        </script>
    @include('vista_docente.modal_fechas_disp')
    @include('vista_docente.modal_sistema_evaluacion')
    @include('vista_docente.modal_fechas_eva')
    @include('vista_docente.modal_proyecto_practica')
    @include('vista_docente.modal_edit_fechas_eva')
@endsection
