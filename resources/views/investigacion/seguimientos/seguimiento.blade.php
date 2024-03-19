@extends('layouts.template')

@section('content')

    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <style>

        .form-check-input[type="radio"]
        {
            transform: scale(1.5);
            margin-right: 5px;
        }
        #numero-header {
            width: 30px;
        }

        #descripcion-header
        {

            width: 220px;
        }

        .cumple-header
        {

            width: 110px;
        }

        #comentarios-header
        {
            width: 255px;
        }



    </style>

    <div class="container">
        <div class="row">

            <div class="col-md-10 offset-md-1">
                <h3 style="text-align: center; line-height: 1.5; font-weight: bold;">SEGUIMIENTO Y EVALUACIÓN DE PROYECTOS DE INVESTIGACIÓN DEL
                    TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO</h3>



                <div class="col mr-2">
                    <h4 class="title mt-3 text-primary">{{$informes_todo->titulo}}</h4>
                    <div class="text-md text-primary mb-1">Resumen :
                        <span class="text-md mb-0 mr-3 text-secondary">{{$informes_todo->resumen}}</span>
                    </div>
                    <div class="text-md text-primary mb-1">Fecha Inicio:
                        <span class="text-md mb-0 mr-3 text-secondary">{{$informes_todo->f_inicio}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Fecha Término:
                        <span class="text-md mb-0 mr-3  text-secondary">{{$informes_todo->f_fin}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Clave Registro:
                        <span class="text-md mb-0 mr-3  text-secondary">{{$informes_todo->clave_registro}}</span>
                    </div>

                    <div class="text-md  text-primary mb-1">Metas:</div>
                    @if(isset($descripcionPE) && count($descripcionPE) > 0)
                        <ul>
                            @foreach($descripcionPE as $meta)
                                <li type="circle"><b>Justificación:</b> {{ $meta->descripcion_pe }}</li>
                                <li type="circle"><b>Cantidad lograda:</b> {{ $meta->cantidad_lograda }}</li>
                                <li type="circle"><b>Justificación:</b> {{ $meta->justificacion }}</li>
                                <div class="mt-4"></div>
                            @endforeach
                        </ul>
                    @else
                        <ul>
                            <li>No hay metas registradas para este informe.</li>
                        </ul>
                    @endif


                    <div class="text-md  text-primary mb-1">Actividades:</div>
                    @if(isset($actividades) && count($actividades) > 0)
                        <ul>
                            @foreach($actividades as $actividad)
                                <li type="circle"><b>Descripción:</b> {{ $actividad->actividad_descripcion }}</li>
                                <li type="circle"><b>Cantidad lograda:</b> {{ $actividad->cantidad_lograda }}</li>
                                <li type="circle"><b>Justificación:</b> {{ $actividad->justificacion }}</li>
                                <div class="mt-4"></div>
                            @endforeach
                        </ul>
                    @else
                        <ul>
                            <li>No hay actividades registradas para este informe.</li>
                        </ul>
                    @endif

                    {{--@if(isset($descripcionPE))
                        <ul>
                            @foreach($descripcionPE as $deee)
                            <li type="circle">{{ $deee->descripcion_pe}}</li>
                            @endforeach
                        </ul>
                    @endif--}}

                    <div class="text-md  text-primary mb-1">Documentos del Informe:</div>
                @if(isset($urls[$informes_todo->id_asigna_informes]) && count($urls[$informes_todo->id_asigna_informes]) > 0)
                        <ul>
                            @foreach($urls[$informes_todo->id_asigna_informes] as $url)
                                <li><a href="{{ $url }}" target="_blank">Documento PDF</a></li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-md  text-primary mb-1">No hay documentos disponibles para este informe.</p>
                    @endif


                </div>



                <div class="card-body">
                    @if($errors->has('valores')||$errors->has('valores.*')||$errors->has('evidencia_cronograma')||$errors->has('evidencia_cronograma.*'))
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->get('valores') as $error)
                                    <li>El arreglo no se esta enviando completo</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach($errors->get('valores.*') as $error)
                                    <li>No se contestado el campo de comentatios</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach($errors->get('evidencia_cronograma') as $error)
                                    <li>No se selecciono Sí/No en el formulario</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach($errors->get('evidencia_cronograma.*') as $error)
                                    <li>No se a contestado el campo de Sí/No</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif

                    <form method="POST" action="{{ route('seguimiento-protocolo.store') }}">
                        @csrf
                        <input type="hidden" name="actualizar_informe" value="{{$asignacion->id_asigna_informes}}" >
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                <tr>
                                    <th id="numero-header">#</th>
                                    <th id="descripcion-header">Descripción</th>
                                    <th class="cumple-header">Cumple con la descripción</th>
                                    <th id="comentarios-header">Comentarios</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php $numero = 1; @endphp <!-- Inicializar contador -->
                                @foreach ($preguntas as $pregunta)
                                    <tr >
                                        <td>{{ $numero }}</td>
                                        <td>{{ $pregunta->descripcion }}</td>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="evidencia_cronograma[{{ $pregunta->id_pregunta }}]" value="1" id="si_{{ $pregunta->id_pregunta }}" {{ old('evidencia_cronograma.'.$pregunta->id_pregunta) == 1 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="si_{{ $pregunta->id_pregunta }}">Sí</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="evidencia_cronograma[{{ $pregunta->id_pregunta }}]" value="2" id="no_{{ $pregunta->id_pregunta }}" {{ old('evidencia_cronograma.'.$pregunta->id_pregunta) == 2 ? 'checked' : '' }}>
                                                <label class="form-check-label" for="no_{{ $pregunta->id_pregunta }}">No</label>
                                            </div>
                                        </td>
                                        <td>
                                            <textarea style="height: 120px" class="form-control" name="valores[{{ $pregunta->id_pregunta }}]" rows="3">{{ old('valores.'.$pregunta->id_pregunta) }}</textarea>
                                        </td>
                                    </tr>
                                    @php $numero++; @endphp <!-- Incrementar contador -->
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group">
                            <label><b>¿El proyecto cumple con los criterios para ser aceptado?</b></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="cumplimiento" id="cumplio" value="3" {{ old('cumplimiento') == 3 ? 'checked' : '' }}>
                                <label class="form-check-label" for="cumplio">Cumplió</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="cumplimiento" id="no_cumplio" value="4" {{ old('cumplimiento') == 4 ? 'checked' : '' }}>
                                <label class="form-check-label" for="no_cumplio">No cumplió</label>
                            </div>
                        </div>

                        @if($errors->has('cumplimiento'))
                            <div class="alert alert-danger">
                                @error('cumplimiento')
                                <ul>
                                    <li>No se contesto si cumple con alguno de los criterios de evaluación</li>
                                </ul>
                                @enderror
                            </div>
                        @endif



                        <div class="form-group">
                            <label for="comentarios_generales"><b>Observaciones y comentarios de la evaluación</b></label>
                            <textarea id="comentarios_generales" class="form-control" name="comentarios_generales" rows="4" placeholder ="Ingresa observaciones o comentarios de la evaluación..." maxlength="250" >{{ old('comentarios_generales') }}</textarea>
                        </div>

                        @if($errors->has('comentarios_generales'))
                            <div class="alert alert-danger">
                                @error('comentarios_generales')
                                <ul>
                                    <li>No se contesto el campo de comentarios observacion</li>
                                </ul>
                                @enderror
                            </div>
                        @endif

                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
