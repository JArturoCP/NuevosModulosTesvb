
<div class="modal fade" id="modal_aspectos" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('investigacion-aspecto.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo aspecto</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="descripcion_a">Descripcion</label>
                            <input type="text" name="descripcion_a" class="form-control{{$errors->has('descripcion_a') ? ' is-invalid' : ''}}" placeholder="Descripcion ...">
                            {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>


