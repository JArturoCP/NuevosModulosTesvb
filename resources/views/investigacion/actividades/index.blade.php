
@extends('layouts.template')

@section('template_title')
    Actividades
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Actividades') }}
                            </span>
                        </div>
                    </div>

                    <!-- Cuerpo -->
                    <div class="card-body">

                        <!-- formulario -->
                        <form>

                            <!-- Descripcion varchar -->
                            <div class="mb-3">
                                <label for="formGroupExampleInput" class="form-label">Descripcion</label>
                                <input type="text" class="form-control" name="Descripcion" placeholder="Describe la actividad a realizar">
                            </div>


                            <!-- f_inicial -->
                            <div class="form-row mt-3">
                                <label for="formGroupExampleInput" class="form-label">Fecha de inicio</label>
                                <div class="col">
                                    <input type="date" class="form-control" name="fecha_inicio" placeholder="Fecha de inicio">
                                </div>
                                <!-- f_final -->
                                <label for="formGroupExampleInput" class="form-label">Fecha de termino</label>
                                <div class="col">
                                    <input type="date" class="form-control" name="fecha_termino" placeholder="Fecha de Termino">
                                </div>
                            </div>


                            <!-- Monto_solicitado -->
                            <div class="input-group mt-3">
                                <label for="formGroupExampleInput" class="form-label">Monto a solicitar </label>

                                <span class="input-group-text mb-3 ">MXN$:</span>
                                <input type="text" class="form-control" name="monto_solicitado">
                            </div>

                            <!-- boton guardar -->
                            <div class="form-row mt-3">
                                <input type="submit" class="btn btn-success" value="Guardar">
                            </div>
                            
                            <table class="table">
                                <label for="archivo_pdf">Actividades registradas</label>
                                <thead>
                                <tr>

                                    <th scope="col">#</th>x
                                    <th scope="col">Actividad </th>
                                    <th scope="col">Fecha de inicio</th>
                                    <th scope="col">Fecha de termino </th>
                                    
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>Determinación de problemática y solución</td>
                                    <td>01/03/2022</td>
                                    <td> 26/03/2022</td>
                                    <td>
                                        <button type="button" class="btn btn-danger">Eliminar
                                            <i class="bi bi-archive-fill"></i>
                                        </button>
                                    </td>
                                    <td>
                                         <input type="submit" class="btn btn-warning" value="Editar ">
                                            <i class="bi bi-archive-fill"></i>
                                        </button>
                                    </td>

                                </tr>
                                <tr>
                                    <th scope="row">2</th>
                                    <td>Estructura de requerimientos</td>
                                    <td>01/04/2022</td>
                                    <td>15/04/2022</td>
                                    <td>
                                        <button type="button" class="btn btn-danger">Eliminar
                                            <i class="bi bi-archive-fill"></i>
                                        </button>
                                    </td>
                                    <td>
                                        <input type="submit" class="btn btn-warning" value="Editar ">
                                        <i class="bi bi-archive-fill"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <i class="bi bi-eye-fill"></i>

                                </tr>
                                <i class="bi bi-eye-fill"></i>

                                </tbody>
                            </table>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
