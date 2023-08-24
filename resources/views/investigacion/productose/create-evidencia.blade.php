<div class="modal fade" id="modal-evidencia{{$producto->id_productose}}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('investigacion-jd-evidencia.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create_evidencia" name="mode_evidencia">
            <input type="hidden" value="{{$producto->id_productose}}" name="id_productose">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar nueva evidencia</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="descripcion_ev">Descripción <small class="text-danger">*</small></label>
                            <input type="text" name="descripcion_ev" id="descripcion_ev" class="form-control" placeholder="Descripción ...">
                            @if(old("mode_evidencia")=='create_evidencia')
                                @error('descripcion_ev') <span class="text-danger">El campo descripción es obligatorio</span> @enderror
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
