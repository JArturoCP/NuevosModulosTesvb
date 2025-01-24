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
        .th-sm
        {
            width: 2px; /* Puedes ajustar el valor según tus necesidades */
        }
    </style>

    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <h3 style="text-align: center; line-height: 1.5; font-weight: bold;">SEGUIMIENTO Y EVALUACIÓN DE PROYECTOS DE INVESTIGACIÓN DEL
                    TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO</h3>

                <div class="col mr-2">
                    <h4 class="title mt-3 text-primary">{{$informes_todo->titulo}}</h4>

                    <div class="text-md text-primary mb-1">Fecha Inicio:
                        <span class="text-md mb-0 mr-3 text-secondary">{{ \Carbon\Carbon::parse($informes_todo->f_inicio)->format('Y-m-d') }}</span>
                    </div>
                    <div class="text-md text-primary mb-1">Fecha Término:
                        <span class="text-md mb-0 mr-3  text-secondary">{{ \Carbon\Carbon::parse($informes_todo->f_fin)->format('Y-m-d') }}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Clave Registro:
                        <span class="text-md mb-0 mr-3  text-secondary">{{$informes_todo->clave_registro}}</span>
                    </div>
                    <p>

                    </p>
                    <div class="text-md  text-primary mt-4">Metas:</div>
                    @if(isset($descripcionPE) && count($descripcionPE) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered  mt-3">
                                <thead>
                                <tr>
                                    <th class="bg-secondary text-white">#</th>
                                    <th class="bg-secondary text-white">Descripción de Metas</th>
                                    <th class="bg-secondary text-white">Cantidad programada</th>
                                    <th class="bg-secondary text-white">Cantidad lograda</th>
                                    <th class="bg-secondary text-white">Justificación</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($descripcionPE as $meta)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$meta->descripcion_pe}}</td>
                                            <td>1</td>
                                            <td>{{$meta->cantidad_lograda}}</td>
                                            <td>{{$meta->justificacion}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered mt-3">
                                <thead>
                                <tr>
                                    <th class="bg-secondary text-white th-sm">#</th>
                                    <th class="bg-secondary text-white">Evidencia de Metas:</th>
                                </tr>
                                </thead>
                                <tbody>
{{-- <<<<<<< HEAD --}}
                                @php
                                    $contador = 1;
                                @endphp
                                @foreach($urls_protprod[$informes_todo->id_asigna_informes] as $url)

                                    <tr>
                                        <td>{{ $contador++ }}</td>
                                        <td><a href="{{ asset($url) }}" target="_blank"><b>Documento PDF</b></a></td>
                                    </tr>
                                @endforeach
{{-- =======
                                    @foreach($descripcionPE as $meta)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td><a href="{{ asset('/storage/'.$meta->documento) }}" target="_blank"><b>Documento PDF</b></a></td>
                                        </tr>
                                    @endforeach
>>>>>>> 3690a1dcfcb22972f37aeef7c9212dddafe99838 --}}
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p>No hay metas registradas para este informe.</p>
                    @endif

                    <div class="text-md  text-primary mt-4">Actividades:</div>
                    @if(isset($actividades) && count($actividades) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered mt-3">
                                <thead>
                                <tr>
                                    <th class="bg-secondary text-white">#</th>
                                    <th class="bg-secondary text-white">Descripción de Actividades</th>
                                    <th  class="bg-secondary text-white">Cantidad programada</th>
                                    <th class="bg-secondary text-white">Cantidad lograda</th>
                                    <th class="bg-secondary text-white">Justificación</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($actividades as $actividad)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $actividad->descripcion }}</td>
                                            <td>1</td>
                                            <td>{{ $actividad->cantidad_lograda }}</td>
                                            <td>{{ $actividad->justificacion }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th class="bg-secondary text-white">#</th>
                                        <th class="bg-secondary text-white">Evidencia de Actividades:</th>
                                        <th class="bg-secondary text-white">Lista de Actividades:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($actividades as $actividad)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td><a href="{{asset('/storage/'.$actividad->documento)}}" target="_blank"><b>Documento PDF</b></a></td>
                                            <td>{{$actividad->etiqueta}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p>No hay actividades registradas para este informe.</p>
                    @endif
                    {{--

                    @if(isset($urls[$informes_todo->id_asigna_informes]) && count($urls[$informes_todo->id_asigna_informes]) > 0)

                        <div class="table-responsive">
                            <table class="table table-bordered mt-3">
                                <thead>
                                <tr>
                                    <th class="bg-secondary text-white">#</th>
                                    <th class="bg-secondary text-white">Evidencia de Actividades:</th>
                                    <th class="bg-secondary text-white">Lista de Actividades:</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $contador = 1;
                                @endphp
                                @foreach($urls[$informes_todo->id_asigna_informes] as $key => $url)
                                    @dd(asset($url))
                                    <tr>
                                        <td>{{ $contador++ }}</td>
                                        <td><a href="{{ asset($url) }}" target="_blank"><b>Documento PDF</b></a></td>
                                        @if(isset($listas[$key]))
                                            <td>{{ $listas[$key]->etiqueta }}</td>
                                        @else
                                            <td></td>
                                        @endif
                                    </tr>
                                @endforeach
                                @for($i = count($urls[$informes_todo->id_asigna_informes]); $i < count($listas); $i++)
                                    <tr>
                                        <td>{{ $contador++ }}</td>
                                        <td></td>
                                        <td>{{ $listas[$i]->etiqueta }}</td>
                                    </tr>
                                @endfor
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-md text-primary mb-1">No hay documentos disponibles para este informe.</p>
                    @endif


--}}
                </div>
                <div class="card-body">
                    @if($errors->has('valores')||$errors->has('valores.*')||$errors->has('evidencia_cronograma')||$errors->has('evidencia_cronograma.*'))
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->get('valores') as $error)
                                    <li>El arreglo no se está enviando completo</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach($errors->get('valores.*') as $error)
                                    <li>No se ha respondido el campo de comentarios</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach($errors->get('evidencia_cronograma') as $error)
                                    <li>No se seleccionó Sí/No en el formulario</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach($errors->get('evidencia_cronograma.*') as $error)
                                    <li>No se ha respondido el campo de Sí/No</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-info" role="alert">
                        Aviso: Todos los campos del formulario deben ser contestados
                    </div>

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
                                    <tr>
                                        <td>{{ $numero }}</td>
                                        <td>{{ $pregunta->descripcion }}</td>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="evidencia_cronograma[{{ $pregunta->id_pregunta }}]" value="10" id="si_{{ $pregunta->id_pregunta }}" {{ old('evidencia_cronograma.'.$pregunta->id_pregunta) == 10 ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="si_{{ $pregunta->id_pregunta }}">Sí</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="evidencia_cronograma[{{ $pregunta->id_pregunta }}]" value="11" id="no_{{ $pregunta->id_pregunta }}" {{ old('evidencia_cronograma.'.$pregunta->id_pregunta) == 11 ? 'checked' : '' }} required>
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
                                <input class="form-check-input" type="radio" name="cumplimiento" id="cumplio" value="12" {{ old('cumplimiento') == 12 ? 'checked' : '' }}>
                                <label class="form-check-label" for="cumplio">Cumplió</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="cumplimiento" id="no_cumplio" value="13" {{ old('cumplimiento') == 13 ? 'checked' : '' }}>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Verificar si el mensaje "No hay metas registradas para este informe" está presente
            var paragraphs = document.querySelectorAll('p');
            var noMetasMensajePresente = Array.from(paragraphs).some(p => p.textContent.includes("No hay metas registradas para este informe"));

            // Si el mensaje está presente
            if (noMetasMensajePresente) {
                // Buscar la fila de la pregunta específica "¿Se cumplen las metas planteadas?"
                var preguntaFila = Array.from(document.querySelectorAll('tr')).find(tr => tr.textContent.includes("¿Se cumplen las metas planteadas?"));

                if (preguntaFila) {
                    // Buscar todos los botones "Sí" y "No" dentro de la fila de la pregunta específica
                    var botonesSi = preguntaFila.querySelectorAll('input[type="radio"][value="10"]');
                    var botonesNo = preguntaFila.querySelectorAll('input[type="radio"][value="11"]');

                    // Verificar si hay al menos un botón "Sí" y "No"
                    if (botonesSi.length > 0 && botonesNo.length > 0) {
                        // Activar el botón "Sí"
                        botonesSi[0].checked = true;
                        // Desactivar el botón "No"
                        botonesNo[0].disabled = true;
                    }

                    // Buscar el campo de texto dentro de la fila de la pregunta específica
                    var textarea = preguntaFila.querySelector('textarea[name^="valores"]');

                    // Establecer el mensaje en el campo de texto y hacerlo no editable
                    if (textarea) {
                        textarea.value = "No hay metas planeadas para este periodo.";
                        textarea.readOnly = true;
                    }
                }
            }
        });
    </script>
@endsection
