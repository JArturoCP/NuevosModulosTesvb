
    <div class="modal fade" id="modal_actividad" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('actividades.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">

            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar Actividad</h4>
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
                                                        <label for="descripcion">Descripcion</label>
                                                        <textarea id="descripcion" type="text" name="descripcion" class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}" placeholder="Descripcion" rows="3"></textarea>
                                                        @if($errors->has('descripcion')) {{--creacion de un span en caso de existir error--}}
                                                        <span class="text-danger">{{ $errors->first('descripcion') }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="form-group">
                                                        {{ Form::label('Monto Solicitado') }}
                                                        <input type="text " name="monto_solicitado" class="form-control{{$errors->has('monto_solicitado') ? ' is-invalid' : ''}}" placeholder="Monto">{!! $errors->first('Monto Solicitado', '<div class="invalid-feedback">:message</p>') !!}
                                                        @if($errors->has('monto_solicitado')) {{--creacion de un span en caso de existir error--}}
                                                        <span class="text-danger">{{ $errors->first('monto_solicitado') }}</span>
                                                        @endif
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="form-row mt-3">
                                                            <div class="col">

                                                                <label for="estado_civil">Nombre Protocolo</label>
                                                                <select name="id_protocolo" class="form-control{{$errors->has('id_protocolo') ? ' is-invalid' : ''}}" placeholder="Protocolo"  readonly>
                                                                    <option value="{{$protocolo->id_protocolo}}" >{{$protocolo->titulo}}</option>
                                                                </select>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Fecha de Inicio') }}
                                                                <input type="date"  name="f_inicial" class="form-control{{$errors->has('f_inicial') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">{!! $errors->first('Fecha de Inicio', '<div class="invalid-feedback">:message</p>') !!}
                                                                @if($errors->has('f_inicial')) {{--creacion de un span en caso de existir error--}}
                                                                <span class="text-danger">{{ $errors->first('f_inicial') }}</span>
                                                                @endif
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Fecha Final') }}
                                                                <input type="date"  name="f_final" class="form-control{{$errors->has('f_final') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">
                                                                @if($errors->has('f_final')) {{--creacion de un span en caso de existir error--}}
                                                                <span class="text-danger">{{ $errors->first('f_final') }}</span>
                                                                @endif
                                                            </div>

                                                        </div>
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

