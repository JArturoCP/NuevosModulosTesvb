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
                                <input type="text" class="form-control" id="formGroupExampleInput" placeholder="Describe la actividad a realizar">
                            </div>


                             <!-- f_inicial -->
                             <div class="form-row mt-3">
                                <label for="formGroupExampleInput" class="form-label">Duracion</label> 
                                <div class="col">
                                    <input type="date" class="form-control" name="fecha_inicio" placeholder="Fecha de inicio">
                                </div>
                            <!-- f_final -->
                                <div class="col">
                                    <input type="date" class="form-control" name="fecha_termino" placeholder="Fecha de Termino">
                                </div>
                            </div>
                            

                            <!-- Monto_solicitado --> 
                            <div class="input-group mb-3">
                                <label for="formGroupExampleInput" class="form-label">Monto a solicitar </label> 
                                
                                <span class="input-group-text">MXN$:</span>
                                <input type="text" class="form-control" aria-label="Dollar amount (with dot and two decimal places)">
                            </div>

                            <!-- boton guardar --> 
                            <div class="form-row mt-3">
                                <input type="submit" class="btn btn-success" value="Guardar">
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection