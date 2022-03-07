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

                                <div class="form-floating">
                                    </select>
                                    <label for="floatingSelect">Línea de Investigación</label>
                                    <select class="form-select" id="floatingSelect" aria-label="Floating label select example">
                                        <option selected>Selecciona una línea de Investigacion</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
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
                                    <label for="f_inicio">Fecha de inicio</label>
                                    <input type="date" class="form-control" name="f_inicio" placeholder="Fecha de inicio">
                                </div>
                                <div class="col">
                                    <label for="f_final">Fecha de termino</label>
                                    <input type="date" class="form-control" name="f_final" placeholder="Fecha de Termino">
                                </div>


                                <div class="col">
                                    <label for="f_final">Selecciona el protocolo en archivo PDF</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="archivo_pdf" name="archivo_pdf" >
                                        <label class="custom-file-label" for="archivo_pdf">Selecciona un archivo</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row mt-3 d-md-block ">
                                <input type="submit" class="btn btn-success" value="Guardar">
                                <input type="submit" class="btn btn-warning" value="Editar ">
                                <input type="submit" class="btn btn-danger" value="Eliminar ">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
