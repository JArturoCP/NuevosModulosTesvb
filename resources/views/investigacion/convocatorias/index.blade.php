
@extends('layouts.template')

@section('template_title')
    Convocatorias
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Convocatorias') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">

                        <form>
                            <div class="form-row mt-3">
                                    <div class="col">
                                    <label for="fecha_inicio">Fecha de inicio</label>
                                        <input type="date" class="form-control" name="fecha_inicio" placeholder="fecha de inicio">
                                    </div>
                                    <div class="col">
                                    <label for="fecha_termino">Fecha de finalización</label>
                                        <input type="date" class="form-control" name="fecha_termino" placeholder="fecha de Termino">
                                    </div>
                                </div>

                                <div class="form-row mt-3">
                                    <div class="col">
                                        <label for="observaciones">Observaciones</label>
                                        <textarea id="observaciones" name="observaciones" class="form-control">
                                        </textarea>
                                    </div>
                                
                                    <div class="col">
                                        <label for="archivo_pdf">Selecciona el archivo que desees subir</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="archivo_pdf" name="archivo_pdf" >
                                                <label class="custom-file-label" for="archivo_pdf">Selecciona un archivo</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 
                               </div>
                                    <div class="form-row mt-3 d-md-block  ">
                                    <input type="submit" class="btn btn-success" value="Guardar">
                                    <input type="submit" class="btn btn-warning" value="Editar ">
                                    <input type="submit" class="btn btn-danger" value="Eliminar ">
                                </div>*/-->

                                <table class="table">
                                    <label for="archivo_pdf">Convocatorias Disponibles </label>
                                    <thead>
                                    <tr>

                                        <th scope="col">#</th>x
                                        <th scope="col">Concocatoria  </th>
                                        <th scope="col">Fecha de inicio</th>
                                        <th scope="col">Fecha de finalizacion </th>
                                        
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <th scope="row">1</th>
                                        <td>Convocatoria 2022 para Fomentar y Fortalecer las Vocaciones Científicas</td>
                                        <td>15/07/2022</td>
                                        <td> 26/09/2022</td>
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
                                        <td>Convocatoria 2022 Nacional para Fomentar y Fortalecer las Vocaciones Científicas.</td>
                                        <td>10/2022</td>
                                        <td>16/12/2022</td>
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
                            </div>
 
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection