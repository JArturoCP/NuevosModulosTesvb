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
                                {{ __('Evidencias') }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <form>
                            <div class="form-row mt-3">

                                <div class="col">
                                    <label for="Descripcion">Descripcion</label>
                                    <textarea id="descripcion_ev" name="descripcion" class="form-control">
                                    </textarea>
                                <div class="col">
                                <label for="id_producto">Producto</label>
                                <textarea id="id_producto" name="id_producto" class="form-control">
                                    </textarea>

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
