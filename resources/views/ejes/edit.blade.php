@extends('layouts.template')

@section("usuarios")
    active
@endsection
@section("content")
    <div class="w3-container">
        <div class="w3-card-4 " style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h1 style="color:white;font-size: 1.75rem;">Editar eje</h1>
                    <button onclick="window.history.back()" class="btn btn-secondary">Regresar</button>
                </div>
            </header>
            <div class="w3-container">
                <div class="card-body">
                    {!! Form::model($ejes, ['route' => ['ejes.update', $ejes->id],'method'=>'PATCH']) !!}
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="descripcion">Nombre del eje</label>
                                {!! Form::text('descripcion', $ejes->descripcion, array('class' => 'form-control')) !!}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                            <button type="submit" class="mt-3 btn btn-primary text-capitalize border border-left border-right
                            border-top border-bottom border-light rounded-lg active text-decoration-non">Guardar</button>
                        </div>
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <style>
        .form-control {
            width: 50%; /*ancho del input*/
            height: 35%; /*altura del input*/
        }
    </style>
@endsection
