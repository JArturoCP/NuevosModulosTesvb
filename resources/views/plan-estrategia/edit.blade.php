@if(isset($planEstrategia))
    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <form method="POST" action="{{ route('plan-estrategias.update', $planEstrategia) }}" role="form" enctype="multipart/form-data">

            @method('PUT') <!-- Utilizamos el método PUT para indicar una solicitud de actualización -->
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar estrategias</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="">
                                <div class="col-md-13">
                                    @includeif('partials.errors')
                                    <div class="card card-default">
                                        <div class="card-header">
                                            <span class="card-title">Actualizar Estrategias</span>
                                        </div>
                                        <div class="card-body">
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        <label for="estrategias">Estrategias</label>
                                                        <input type="text" name="estrategias" class="form-control" value="{{ $planEstrategia->estrategias }}">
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
@endif
