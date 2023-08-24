<div class="modal fade" id="modal-institucion" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('instituciones-jd-instituciones.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Agregar Institución</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="desc_institucion">Nombre de la Insitución  <small class="text-danger">*</small> </label>
                            <input type="text" name="desc_institucion" class="form-control" placeholder="Agregar nombre">
                            @if (old("mode")=='create')
                                @error('desc_institucion')<div class="text-danger">El campo nombre de la institución es obligatorio</div>@enderror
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
