@extends('layouts.template')

@section("libros")
    active
@endsection
@section("content")
    <style>
        .modal-content {
            border-radius: 10px;
        }

        .modal-body td {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 8px;
            font-weight: bold;
            font-style: italic;
        }
        .modal-header
        {
            text-align: center;
        }
    </style>
    <div class="modal fade bd-example-modal-md" id="unidad_subtema" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="align-items: center">
        <div class="modal-dialog modal-xl">
            <div class="modal-content rounded">
                <div class="modal-header" style="background-color: #1a386a; color: white; border-bottom: none; text-align: center">
                    <h5 class="modal-title" id="myLargeModalLabel" style="text-align: center">Criterios de Evaluación</h5>
                </div>
                <form method="POST" action="{{ route('gnral_analisis.store') }}" role="form" onsubmit="return validar()" enctype="multipart/form-data" id="form" class="verificar">
                    @csrf
                    <div class="modal-body w1-container" style="background-color: white; font-family: sans-serif;">
                        <input type="number" name="id_analisis" value="{{$id_analisis}}" hidden>
                        <table class="table" style="table-layout: initial">
                            <tr>
                                <td>Numero Estudiantes</td>
                                <td colspan="2"><input type="text" name="num_estudiantes" required></td>
                                <td>Hombres</td>
                                <td><input type="text" name="estudiantes_hombre" required></td>
                                <td>Mujeres</td>
                                <td><input type="text" name="estudiantes_mujeres" required></td>
                            </tr>
                            <tr>
                                <td>Numero de Estudiantes en curso de repetición</td>
                                <td colspan="2"><input type="text" name="estudiantes_repeticion" required></td>
                                <td>Numero de estudiantes en curso especial</td>
                                <td colspan="3"><input type="text" name="estudiantes_especial" required></td>
                            </tr>
                            <tr>
                                <td>Resultados y Análisis de la Evaluación Diagnóstica</td>
                                <td colspan="6"><input type="text" name="resul_evaluacion_diag" required></td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary verificar">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
