@extends('layouts.template')

@section('template_title')
    Evaluación de Protocolos
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span id="card_title">
                    {{ __('Listado de protocolos a evaluar') }}
                </span>
            </div>
        </div>

        <div class="card-body">
             <div class="row">

                @if (count($protocolos)==null)
                    <div class="card col-12 mb-4 py-3 border-bottom-primary">
                        <div class="card-body text-center">
                            No hay protocolos por mostrar
                        </div>
                    </div>
                @endif

                @foreach($protocolos as $protocolo)
                        <div class="col-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="text-primary">{{$protocolo->titulo}}</h5>
                                    <div class="card-body">
                                        <b>Línea</b><p>{{$protocolo->linea->descripcion_l}}</p>
                                        <b>Fecha inicio</b><p>{{ucwords($protocolo->f_inicio->formatLocalized('%A %d %B %Y'))}}</p>
                                        <b>Fecha termino</b><p>{{ucwords($protocolo->f_fin->formatLocalized('%A %d %B %Y'))}}</p>
                                        <b>Investigador responsable</b><p>{{$protocolo->investigadorResponsable->user->name ?? 'Sin datos registrados'}}</p>

                                    @foreach ($investigadores as $investigador)
                                            @if ($protocolo->asignacionEvaluacion == true)
                                                @if($protocolo->asignacionEvaluacion->id_investigador==$investigador->id_investigador)
                                                    <b>Evaluador responsable</b><p>{{$investigador->investigador->user->name ?? 'Sin registros'}}</p>
                                                @endif

                                            @endif

                                        @endforeach
                                        {{--<div class="col-12 d-flex justify-content-center">
                                            <button type="submit" class="btn btn-primary mt-3 mr-2 float-right" title="Evaluar Protocolo">Evaluar   </button>
                                            <br>
                                        </div>--}}
                                        <br>
                                        <div id="evaluacion" class="modal fade">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                        <h4 class="modal-title">Evaluacion de Protocolos</h4>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Título del proyecto:</p>
                                                        <body>
                                                            <h1>Estructura del Protocolo</h1>
                                                            <table border="1">
                                                                <tr>
                                                                    <th></th>
                                                                    <th>SI/NO/NO APLICA</th>
                                                                    <th>COMENTARIOS</th>
                                                                </tr>
                                                                <tr>
                                                                    <td>Portada: fecha, institución,
                                                                        título del proyecto, línea de
                                                                        investigación, docente
                                                                        responsable y adscripción,
                                                                        docentes colaboradores y
                                                                        adscripción, periodo de
                                                                        vigencia</td>
                                                                    <td>
                                                                        <tr>
                                                                            <td>

                                                                        <select name="">

                                                                        <option value = "02" >SI</option>

                                                                        <option value ="03">NO</option>

                                                                        <option value ="04">NO APLICA</option></td>
                                                                        </tr>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.1 Resumen</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.2 Introduccion</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.3 Planteamiento de problema</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.4 Justificacion</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.5 Hipotesis</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.6 Objetivos(1.6.1 General, 1.6.2 Especificos)</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.7 Antecedentes</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.8 Marco teorico</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.9 Metodologia</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.10 Metas y productos entregables</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.11 Programa de actividades FO-TESVB-114</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.12 Vinculacion con el sector productivo</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.13 Referencias (formato APA)</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2 Lugares en donde se va a desarrollar el proyecto</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3 Infraestructura</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Nombres y firmas</td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                            </table>
                                                            <p>Pertinencia y otros aspectos relevantes</p>
                                                            <table border="1">
                                                                <tr>
                                                                    <th>N.P.</th>
                                                                    <th></th>
                                                                    <th>SI/NO/NO APLICA</th>
                                                                    <th>COMENTARIOS</th>
                                                                </tr>
                                                                <tr>
                                                                    <td>1</td>
                                                                    <td>
                                                                    ¿La línea de investigación corresponde a las registradas y vigentes ante el TecNM?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2</td>
                                                                    <td>
                                                                    ¿El protocolo incluye estudiantes?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3</td>
                                                                    <td>
                                                                    ¿Existe congruencia entre el título, objetivos, metodología, actividades y metas?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4</td>
                                                                    <td>
                                                                    ¿Existe congruencia entre el título, infraestructura y disponibilidad de recursos?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>5</td>
                                                                    <td>
                                                                    ¿Impacta en el desarrollo de la región, el estado, el país, etc.?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>6</td>
                                                                    <td>
                                                                    ¿Coincide la información del protocolo con el formato del Cronograma?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>7</td>
                                                                    <td>
                                                                    ¿El proyecto comienza en los meses marzo o septiembre?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>8</td>
                                                                    <td>
                                                                    ¿El proyecto concluye en los meses febrero o agosto?

                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>9</td>
                                                                    <td>
                                                                    ¿Contiene buena ortografía y puntuación?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>10</td>
                                                                    <td>
                                                                    ¿Se establecen en el cronograma las actividades?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>11</td>
                                                                    <td>
                                                                    ¿Se establecen en el cronograma los productos de la investigación?
                                                                    </td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                            </table>
                                                            <p>Resultado de la evaluacion</p>
                                                            <tr><td style="border:double 5px blue">

                                                                <select name="Fecha">

                                                                <option value = "02" >Aceptado</option>

                                                                <option value ="03">Aceptado con cambios</option>

                                                                <option value ="04">Rechazado</option>
                                                                </select>
                                                                </td><td>
                                                                </p>
                                                                <input type="submit" value="enviar" style="border:ridge 5px white">
                                                                </td>
                                                                </tr>
                                                        </body>
                                                        <p>Comentarios</p>
                                                        <body>
                                                            <form action="index.php" method="get">
                                                                <input type="text" name="user" />

                                                                </form>
                                                            </body>


                                                        <p class="text-warning"><small>Aqui van notas </small></p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                                                        <button type="button" class="btn btn-primary">Guardar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        @if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 1)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-primary">Aceptado</span></h5>
                                                @elseif($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)
                                                    <br><h5><span class="h2 p-2 text-white badge bg-warning">Aceptado con cambios</span></h5>
                                                @else
                                                <a href="#evaluacion" role="button" class="btn btn-large btn-primary" data-toggle="modal">Evaluar</a>
                                                    <br><h5><span class="h2 p-2 text-white badge bg-danger">Rechazado</span></h5>
                                                @endif
                                        @else
                                            @if ($protocolo->asignacionEvaluacion == true)
                                                <a href="{{ route('investigacion-r-estructura.evaluacionProtocolo', $protocolo->id_protocolo) }}" class="btn btn-primary mt-3 mr-2 float-right" >
                                                    <i class="material-icons" title="Evaluar Protocolo">Evaluar</i>
                                                </a>

                                            @else
                                            <a href="#evaluacion" role="button" class="btn btn-large btn-primary" data-toggle="modal">Evaluar</a>
                                                <br><h5><span class="h2 p-2 text-white badge bg-danger">No existe encargado de evaluacion</span></h5>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
{!! Toastr::message() !!}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
@endsection

