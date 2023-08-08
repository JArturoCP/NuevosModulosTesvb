<div class="modal fade" id="modal-edit-institucion{{ $institucion->id_institucion}}" role="dialog">
    <div class="modal-dialog">

        <form method="POST" action="{{ route('instituciones-jd-instituciones.update', $institucion->id_institucion) }}"  role="form" enctype="multipart/form-data">
            @csrf
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$institucion->id_institucion}}" name="mode">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Editar Institución</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="desc_institucion">Nombre de la Insitución  <small class="text-danger">*</small> </label>
                            <input type="text" name="desc_institucion" value="{{$institucion->desc_institucion}}" class="form-control" placeholder="Modificar nombre">
                            @if(old("id_institucion")==$institucion->id_institucion)
                                @error('desc_institucion') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-white">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </form>
    </div>
</div>