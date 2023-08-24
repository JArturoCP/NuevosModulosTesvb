<div class="modal fade" id="modal-create-convenio" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('investigacion-jd-convenios.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo convenio</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="institucion">Institución <small class="text-danger">*</small></label>
                            <input type="text" name="institucion" id="institucion"  value="{{old('institucion')}}" class="form-control" placeholder="Nombre institución">
                            @if($errors->any())
                                @error('institucion') <span class="text-danger">El campo institución es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12">
                            <label for="terminos">Términos <small class="text-danger">*</small></label>
                            <textarea name="terminos" id="terminos" class="form-control">{{old('terminos')}}</textarea>
                            @if($errors->any())
                                @error('terminos') <span class="text-danger">El campo términos es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12">
                            <label for="convenio">Convenio <small class="text-danger">*</small></label>
                            <input type="file" name="convenio" id="convenio" class="form-control" value=""{{old('convenio')}}"  >
                            @if($errors->any())
                                @error('convenio') <span class="text-danger">El campo convenio es obligatorio</span> @enderror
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


