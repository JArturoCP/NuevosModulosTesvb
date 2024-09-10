<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('plan-productos.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar producto esperado</h4>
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
                                            {{ Form::label('Producto esperado') }}
                                            <textarea
                                                rows="4"
                                                type="text"
                                                name="descripcion"
                                                class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                placeholder="Producto esperado"
                                                onclick="setCursorToStart(this)"
                                                data-first-click="true"
                                                style="height: 50%"
                                            ></textarea>

                                            <script>
                                                function setCursorToStart(element) {
                                                    if (element.getAttribute("data-first-click") === "true") {
                                                        element.focus();
                                                        element.setSelectionRange(0, 0);
                                                        element.setAttribute("data-first-click", "false");
                                                    }
                                                }
                                            </script>

                                            {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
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
