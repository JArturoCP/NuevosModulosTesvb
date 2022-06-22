

    <div class="modal fade" id="modal_lineas" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('lineas.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">

            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar Lineas</h4>
                </div>

                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                <div class="card card-default">
                                    <div class="card-body">
                                            @csrf
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        {{ Form::label('descripcion') }}
                                                        <input type="text" name="descripcion_l" class="form-control{{$errors->has('descripcion_l') ? ' is-invalid' : ''}}" placeholder="Descripcion">
                                                        @if($errors->has('descripcion_l')) {{--creacion de un span en caso de existir error--}}
                                                        <span class="text-danger">{{ $errors->first('descripcion_l') }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="form-group">
                                                        {{ Form::label('id_carrera') }}
                                                        <input type="text" name="id_carrera" class="form-control{{$errors->has('id_carrera') ? ' is-invalid' : ''}}" placeholder="id_carrera">
                                                        @if($errors->has('id_carrera')) {{--creacion de un span en caso de existir error--}}
                                                        <span class="text-danger">{{ $errors->first('id_carrera') }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>
