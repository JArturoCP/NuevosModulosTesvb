<div class="modal fade" id="open_modal_estrategia" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('plan-estrategias.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar estrategias</h4>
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
                                            {{ Form::label('estrategia esperada') }}
                                            <textarea  rows="15" type="text" name="estrategias"
                                                      class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                      placeholder="Estrategia">
                                                        </textarea>
                                            {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
                                            @if(session("CreaEstra"))
                                            <input type="text" name="id_temarzio" hidden value="{{$datos_materia_docente[0]->id_temario}}">
                                            <input type="text" name="id_unidad" hidden value="{{$subtema[0]->id_unidad}}">
                                            <input type="integer" name="grupo" hidden value="{{$datos_materia_docente[0]->grupo}}">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>

