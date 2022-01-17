<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('plan-subtemas.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Subtema</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            {{ Form::label('Unidad') }}
                                            <select name="id_unidad" class="form-control">
                                                <option value="">---Selecciona la Unidad---</option>
                                                @foreach($planUnidades as $planUnidade)
                                                    <option class="form-group"
                                                            value="{{ $planUnidade ['id_unidad'] }}">{{$planUnidade ['nombre']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('Subtema') }}
                                            <input type="text" name="descripcion"
                                                   class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                   placeholder="Subtema">
                                            {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Enviar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>
