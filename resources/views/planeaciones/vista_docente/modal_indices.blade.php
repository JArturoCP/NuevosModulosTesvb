<div class="modal fade" id="modal_indices" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('guardar.indice', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" role="form" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Índices de Aprovechamiento</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            {{ Form::label('Indice de Aprovechamiento') }}
                                            <textarea style="width: 65%" rows="8" name="desc_indice" class="form-control{{$errors->has('desc_indice') ? ' is-invalid' : ''}}" placeholder="Descripción del índice" onclick="setCursorToStart(this)" data-first-click="true"></textarea>
                                            {!! $errors->first('desc_indice', '<div class="invalid-feedback">:message</div>') !!}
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
