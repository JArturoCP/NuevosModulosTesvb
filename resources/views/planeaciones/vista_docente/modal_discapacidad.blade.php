<div class="modal fade" id="myModalD" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('guardar.descripcion', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" role="form" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Descripción de Discapacidad</h4>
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
                                            {{ Form::label('Descripción de Discapacidad') }}
                                            <textarea style="width: 65%" rows="8" name="descripcion" class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}" placeholder="Descripción de la discapacidad" onclick="setCursorToStart(this)" data-first-click="true"></textarea>

                                            <script>
                                                function setCursorToStart(element) {
                                                    if (element.getAttribute("data-first-click") === "true") {
                                                        element.focus();
                                                        element.setSelectionRange(0, 0);
                                                        element.setAttribute("data-first-click", "false");
                                                    }
                                                }
                                            </script>

                                            {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</div>') !!}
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
