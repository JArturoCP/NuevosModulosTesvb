@if(isset($planEstrategia))
    <div class="modal fade" id="editModal{{ $planEstrategia->id_estrategia }}" role="dialog">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('plan-estrategias.update', $planEstrategia->id_estrategia) }}" role="form" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar estrategias</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label for="estrategias">Estrategias</label>
                                            <input type="text" name="estrategias" class="form-control{{ $errors->has('estrategias') ? ' is-invalid' : '' }}" value="{{ $planEstrategia->estrategias }}">
                                            {!! $errors->first('estrategias', '<div class="invalid-feedback">:message</div>') !!}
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
@endif
