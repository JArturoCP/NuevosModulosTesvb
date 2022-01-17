<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('plan-unidades.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Unidad </h4>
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
                                                    {{ Form::label('numero') }}
                                                    <input type="text" name="numero"
                                                           class="form-control{{$errors->has('numero') ? ' is-invalid' : ''}}"
                                                           placeholder="numero">
                                                    {!! $errors->first('numero', '<div class="invalid-feedback">:message</p>') !!}
                                                </div>
                                                <div class="form-group">
                                                    {{ Form::label('nombre') }}
                                                    <input type="text" name="nombre"
                                                           class="form-control{{$errors->has('nombre') ? ' is-invalid' : ''}}"
                                                           placeholder="nombre">
                                                    {!! $errors->first('nombre', '<div class="invalid-feedback">:message</p>') !!}
                                                </div>
                                                <div class="form-group">
                                                    {{ Form::label('Temario') }}
                                                    <select name="id_temario" class="form-control">
                                                        <option value="">---Selecciona El Temario---</option>
                                                        @foreach($planTemarios as $planTemario)
                                                            <option class="form-group"
                                                                    value="{{ $planTemario['id_temario']}}">{{$planTemario['enlace']}}</option>
                                                        @endforeach
                                                    </select>
                                                    {!! $errors->first('id_temarios', '<div class="invalid-feedback">:message</p>') !!}
                                                </div>
                                                <div class="form-group">
                                                    {{ Form::label('Competencia de la unidad') }}
                                                    <input type="text" name="competencia"
                                                           class="form-control{{$errors->has('competencia') ? ' is-invalid' : ''}}"
                                                           placeholder="competencia">
                                                    {!! $errors->first('competencia', '<div class="invalid-feedback">:message</p>') !!}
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
                    <button type="submit" class="btn btn-primary">Enviar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>



