@extends('layouts.template')

@section("usuarios")
    active
@endsection

@section("content")
    <div class="w3-container">
        <!-- Modal -->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">Actualizar Descripción del Eje</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body" style="justify-content: center">
                            {!! Form::model($ejes, ['method' => 'PATCH','route' => ['ejes.update', $ejes->id]]) !!}
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <label for="descripcion">Descripción</label>
                                        {!! Form::text('descripcion', null, array('class' => 'form-control')) !!}
                                    </div>
                                </div>
                            </div>
                            {!! Form::close() !!}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-dark">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-control {
            width: 50%; /* ancho del input */
            height: 35%; /* altura del input */
        }
    </style>

    <script>
        $(document).ready(function() {
            $('#myModal').modal('show');
        });
    </script>
@endsection
