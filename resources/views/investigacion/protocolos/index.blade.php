@extends('layouts.template')

@section('template_title')
    Registrar Protocolo
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Registrar Protocolo') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <form>
                            <div class="form-row mt-3">
                                <div class="col">
                                    <label for="titulo">Titulo</label>
                                    <textarea id="titulo" name="titulo" class="form-control">
                                    </textarea>
                                </div>
                            </div>
                                <div class="form-row mt-3">
                                    <div class="col">
                                        <label for="resumen">Resumen</label>
                                        <textarea id="resumen" name="resumen" class="form-control">
                                    </textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row mt-3">
                                <div class="col">
                                    <input type="date" class="form-control" name="f_inicio" placeholder="Fecha de inicio">
                                </div>
                                <div class="col">
                                    <input type="date" class="form-control" name="f_final" placeholder="Fecha de Termino">
                                </div>
                            </div>
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Linea de Investigacion
                                    </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#">Action</a>
                                        <a class="dropdown-item" href="#">Another action</a>
                                        <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                </div>

                            </div>
                                <div class="col">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="archivo_pdf" name="archivo_pdf" >
                                        <label class="custom-file-label" for="archivo_pdf">Selecciona un archivo</label>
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
