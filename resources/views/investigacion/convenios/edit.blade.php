<div class="modal fade" id="modal-edit-convenio{{$convenio->id_proyectov}}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jd-convenios.update', $convenio) }}"  role="form" enctype="multipart/form-data">

            {{ csrf_field() }}
            {{ method_field('PATCH') }}

            <input type="hidden" name="edicion" value="1">
            <input type="hidden" name="editDatos" value="{{$convenio->id_proyectov}}">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar Convenio</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="institucion">Institución <small class="text-danger">*</small></label>
                            <input type="text" name="institucion" id="institucion"  value="{{$convenio->desc_institucion}}" class="form-control" placeholder="Nombre institución">
                            @if($errors->any())
                                @error('institucion') <span class="text-danger">El campo institución es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12">
                            <label for="terminos">Términos <small class="text-danger">*</small></label>
                            <textarea name="terminos" id="terminos" class="form-control">{{$convenio->terminos_convenio}}</textarea>
                            @if($errors->any())
                                @error('terminos') <span class="text-danger">El campo términos es obligatorio</span> @enderror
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


