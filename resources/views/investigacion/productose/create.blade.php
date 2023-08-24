<div class="modal fade" id="modal-producto" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('investigacion-jd-productose.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar Nuevo Producto</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="descripcion_pe">Descripción <small class="text-danger">*</small></label>
                            <input type="text" name="descripcion_pe" id="descripcion_pe" class="form-control" placeholder="Descripción ...">
                            @if(old("mode")=='create')
                                @error('descripcion_pe') <span class="text-danger">El campo descripción es obligatorio</span> @enderror
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-white">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>
