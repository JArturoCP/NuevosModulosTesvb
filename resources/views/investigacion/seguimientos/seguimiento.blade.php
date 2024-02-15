@extends('layouts.template')

@section('content')

<style>

    .form-check-input[type="radio"] 
    {
        transform: scale(1.5); 
        margin-right: 5px;
    }

    
</style>

    <div class="container">
        <div class="row">

            <div class="col-md-10 offset-md-1">
                <h3 style="text-align: center; line-height: 1.5; font-weight: bold;">
                    SEGUIMIENTO Y EVALUACIÓN DE PROYECTOS DE INVESTIGACIÓN DEL
                    TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO</h3>
                
                <div class="col mr-2">
                    <h4 class="title mt-3 text-primary">{{$protocolos->titulo}}</h4>
                    <div class="text-md text-primary mb-1">Clave Registro:
                        <span class="text-md mb-0 mr-3 text-secondary">{{$protocolos->clave_registro}}</span>
                    </div>
                    <div class="text-md text-primary mb-1">Línea:
                        <span class="text-md mb-0 mr-3 text-secondary">{{$protocolos->linea->descripcion_l}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Fecha Inicio:
                        <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolos->f_inicio))}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Fecha Término:
                        <span class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolos->f_fin))}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Resumen:
                        <span class="text-md mb-0 mr-3  text-secondary">{{$protocolos->resumen}}</span>
                    </div>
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

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Descripción</th>
                                        <th>Cumple con la descripción</th>
                                        <th>Comentarios</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($preguntas as $pregunta)
                                        <tr>
                                            <input type="hidden" name="id_pregunta[]" value="{{$pregunta->id_pregunta}}">
                                            <td>{{ $pregunta->id_pregunta }}</td>
                                            <td>{{ $pregunta->descripcion }}</td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="evidencia_cronograma[{{ $pregunta->id_pregunta }}]" value="1" id="si_{{ $pregunta->id_pregunta }}">
                                                    <label class="form-check-label" for="si_{{ $pregunta->id_pregunta }}">Sí</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="evidencia_cronograma[{{ $pregunta->id_pregunta }}]" value="2" id="no_{{ $pregunta->id_pregunta }}">
                                                    <label class="form-check-label" for="no_{{ $pregunta->id_pregunta }}">No</label>
                                                </div>
                                            </td>

                                            
                                            <td>
                                               <textarea class="form-control" name="valores[{{ $pregunta->id_pregunta }}]" rows="3" ></textarea>
                                            </td>

                                            
                                        </tr>
                                    @endforeach
                                </tbody>   
                            </table>
                        </div>

                        <div class="form-group">
                            <label><b>¿El proyecto cumple con los criterios para ser aceptado?</b></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="cumplimiento" id="cumplio" value="3" >
                                <label class="form-check-label" for="cumplio">Cumplió</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="cumplimiento" id="no_cumplio" value="4" >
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
                            <textarea id="comentarios_generales" class="form-control" name="comentarios_generales" rows="4" placeholder ="Ingresa observaciones sy comentarios de la evaluación en esta parte..." maxlength="250" ></textarea>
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
