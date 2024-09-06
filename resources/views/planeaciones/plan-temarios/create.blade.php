<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('plan-temarios.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar temario</h4>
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
                                                        {{ Form::label('Materias') }}
                                                        <select name="id_materia" class="form-control">
                                                            <option value="">---Selecciona la Materia---</option>
                                                            @foreach($gnral_materias as $gnral_materia)
                                                                <option class="form-group"
                                                                value="{{ $gnral_materia ['id_materia'] }}">{{$gnral_materia ['nombre']}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        {{ Form::label('competencia a desarrollar') }}
                                                        <input type="text" name="competencia_d"
                                                               class="form-control{{$errors->has('competencia_d') ? ' is-invalid' : ''}}"
                                                               placeholder="Competencia">
                                                        {!! $errors->first('competencia_d', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group">
                                                        {{ Form::label('enlace') }}
                                                        <input type="text" name="enlace"
                                                               class="form-control{{$errors->has('enlace') ? ' is-invalid' : ''}}"
                                                               placeholder="Enlace del Temario">
                                                        {!! $errors->first('enlace', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group">
                                                        {{ Form::label('fuentes de Informaciòn ') }}
                                                        <textarea type="text" name="fuentes_i"
                                                                  class="form-control{{$errors->has('fuentes_i') ? ' is-invalid' : ''}}"
                                                                  placeholder="Fuentes"></textarea>
                                                        {!! $errors->first('fuentes_i', '<div class="invalid-feedback">:message</p>') !!}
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
                    <button type="submit" class="btn btn-primary">Enviar3</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>
