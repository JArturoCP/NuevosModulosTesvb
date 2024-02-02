@extends('layouts.template')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <h3 style="text-align: center; line-height: 1.5; font-weight: bold;">
                    SEGUIMIENTO Y EVALUACIÓN DE PROYECTOS DE INVESTIGACIÓN DEL
                    TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO</h3>

                <div class="card-body">
                    <form method="POST" action="#">
                        @csrf

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                <tr>
                                    <th></th>
                                    <th>CRITERIOS DE EVALUACIÓN</th>
                                    <th>SI/NO</th>
                                    <th>COMENTARIOS</th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr>
                                    <td>1</td>
                                    <td>¿El proyecto está autorizado para desarrollarse?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>¿El informe corresponde al periodo a evaluar?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>¿Las actividades realizadas corresponden al cronograma de actividades?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>¿Las evidencias demuestran el cumplimiento de las actividades establecidas en el cronograma?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>5</td>
                                    <td>¿Se cumplen las metas planteadas?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>6</td>
                                    <td>¿El formato es llenado correctamente sin omitir información?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>7</td>
                                    <td>¿Colaboran estudiantes en el proyecto?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>8</td>
                                    <td>¿Entregó un informe técnico de acuerdo con el cronograma de actividades?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>9</td>
                                    <td>¿En el informe técnico se realizó la descripción de las actividades?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>10</td>
                                    <td>¿Se utilizaron los formatos actuales? </td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>

                                <tr>
                                    <td>11</td>
                                    <td>¿Contiene el nombre y firma de los participantes?</td>
                                    <td>
                                        <select class="form-control" name="proyecto_autorizado" required>
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="seguimiento_comentario" rows="3"></textarea></td>
                                </tr>


                                </tbody>
                            </table>
                        </div>

                        <div class="form-group">
                            <label>¿El proyecto cumple con los criterios para ser aceptado?</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="proyecto_autorizado" id="cumplio" value="cumplio" required>
                                <label class="form-check-label" for="cumplio">Cumplió</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="proyecto_autorizado" id="no_cumplio" value="no_cumplio" required>
                                <label class="form-check-label" for="no_cumplio">No cumplió</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="comentarios">Observaciones y comentarios de la evaluación</label>
                            <textarea id="comentarios" class="form-control" name="comentarios_generales" rows="4" placeholder="Ingresa observaciones y comentarios de la evaluación en esta parte..."  maxlength="250"></textarea>
                        </div>

                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
