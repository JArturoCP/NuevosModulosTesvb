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
                                {{ __('Cargar Convocatoria') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <form>
                            <div class="form-row mt-3">
                                <div class="col">
                                    <input type="date" class="form-control" name="fecha_inicio" placeholder="Fecha de inicio">
                                </div>
                                <div class="col">
                                    <input type="date" class="form-control" name="fecha_termino" placeholder="Fecha de Termino">
                                </div>
                            </div>

                            <div class="form-row mt-3">
                                <div class="col">
                                    <label for="observaciones">Observaciones</label>
                                    <textarea id="observaciones" name="observaciones" class="form-control">
                                    </textarea>
                                </div>
                                
                                <div class="col">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="archivo_pdf" name="archivo_pdf" >
                                        <label class="custom-file-label" for="archivo_pdf">Selecciona un archivo</label>
                                    </div>
                                </div>
                            </div>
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