@extends('layouts.template')
@section('template_title')
    Lineas de Investigacion
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Lineas de Investigacion') }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-row mt-3">
                            <div class="col">
                                <label for="descripcion_i">Descripcion</label>
                                <textarea id="descripcion_i" name="descripcion_i" class="form-control">
                                    </textarea>
                            </div>
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Carrera
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <a class="dropdown-item" href="#">Something else here</a>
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
@endsection
