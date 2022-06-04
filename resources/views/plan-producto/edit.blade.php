
@if(session("edit"))
    @php $planProducto=session()->get("edit") @endphp

<div class="modal fade" id="open_modal_edit" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST"
              action="{{ route('plan-productos.update', $planProducto->id_productos) }}"
              role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Modificar Producto Academico</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                <div class="card card-default">
                                    <div class="card-header">
                                        <span class="card-title">Update Plan Producto</span>
                                    </div>
                                    <div class="card-body">
                                            @method('PATCH')
                                            @csrf
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        {{ Form::label('descripcion') }}
                                                        <input type="text" name="descripcion"
                                                               class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                               placeholder="Descripcion" value="{{$planProducto->descripcion}}">

                                                        {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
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
                </div>
            </div>
        </form>

    </div>
</div>

    @endif
