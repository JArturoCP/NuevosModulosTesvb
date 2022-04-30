@if(session("show"))
    @php $planProducto=session()->get("show") @endphp
    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('plan-productos.destroy', $planProducto->id_producto) }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">¿Eliminar Producto Esperado?</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div>
                                <div class="col-md-13">
                                    @includeif('partials.errors')
                                    @method('DELETE')
                                    @csrf
                                    <div class="box box-info padding-1">
                                        <div class="box-body">
                                            <div class="form-group">
                                                {{ Form::label('Producto Esperado') }}
                                                <textarea disabled='disabled' rows="15" type="text" name="descripcion"
                                                          class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                          placeholder="Descripcion"
                                                          value="{{$planProducto->descripcion}}">{{$planProducto->descripcion}}</textarea>
                                                {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <button type="submit"  class="btn btn-danger btn-sm">Eliminar</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif