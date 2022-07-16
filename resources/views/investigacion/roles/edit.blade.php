<div class="modal fade" id="modal-edit-rol{{ $rol->id_rol }}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jd-rol.update', $rol->id_rol) }}"  role="form" enctype="multipart/form-data">
            
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$rol->id_rol}}" name="id_rol">
            
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar rol</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="descripcion_r">Descripción <small class="text-danger">*</small></label>
                            <input type="text" name="descripcion_r" value="{{$rol->descripcion_r}}" class="form-control" placeholder="Escribe el texto*">
                            @if(old("id_rol") == $rol->id_rol)
                                @error('descripcion_r') <span class="text-danger">{{ $message }}</span> @enderror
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


