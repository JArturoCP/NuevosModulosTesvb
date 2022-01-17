@if(session("indexSubtemas"))
    @php $datos_mat=session()->get("datos_materia")@endphp
    @php $subtemas=session()->get("datos_subtemas")@endphp
    <div class="modal fade" id="crear_unidad" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-xl" role="document">
            <form method="POST" action="{{ route('plan-unidades.store') }}" role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Agregar Unidad</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            @includeif('partials.errors')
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
                                        {{ Form::label('id_temario') }}
                                        <input type="text" name="id_temario"
                                               class="form-control{{$errors->has('id_temario') ? ' is-invalid' : ''}}"
                                               placeholder="id_temario"
                                               value="{{$datos_mat[0]->id_temario}}" readonly>
                                        {!! $errors->first('id_temario', '<div class="invalid-feedback">:message</p>') !!}
                                    </div>
                                    <div class="form-group">
                                        {{ Form::label('nombre') }}
                                        <input type="text" name="nombre"
                                               class="form-control{{$errors->has('nombre') ? ' is-invalid' : ''}}"
                                               placeholder="nombre">
                                        {!! $errors->first('nombre', '<div class="invalid-feedback">:message</p>') !!}
                                    </div>
                                    <div class="form-group">
                                        {{ Form::label('Competencia de la unidad') }}
                                        <textarea type="text" name="competencia"
                                                  class="form-control{{$errors->has('competencia') ? ' is-invalid' : ''}}"
                                                  placeholder="competencia">
                                                    </textarea>
                                        {!! $errors->first('competencia', '<div class="invalid-feedback">:message</p>') !!}
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-danger" role="alert">
                                Pasar el id del temario sin pedirlo en el formulario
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
@endif

