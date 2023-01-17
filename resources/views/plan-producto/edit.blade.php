    @if(session("edit"))
    @php $planProducto=session()->get("edit") @endphp
    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">
            <form method="POST"
                  action="{{ route('plan-productos.update', $planProducto->id_producto) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar producto esperado</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div>
                                <div class="col-md-12">
                                    @includeif('partials.errors')
                                    @method('PATCH')
                                    @csrf
                                    <div class="box box-info padding-1">
                                        <div class="box-body">
                                            <div class="form-group">
                                                {{ Form::label('Producto Esperado') }}
                                                <textarea rows="15" type="text" name="descripcion"
                                                          class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                          placeholder="Descripcion"
                                                          value="{{$planProducto->descripcion}}">{{$planProducto->descripcion}}
                                                      </textarea>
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
@endif
