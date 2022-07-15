<div class="modal fade" id="modal-edit-investigador{{ $investigador->id_ivestigador }}" investigadore="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jefe-de-departamento-comite.update', $investigador->id_investigador) }}"  investigadore="form" enctype="multipart/form-data">
            
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$investigador->id_investigador}}" name="id_investigador">
            
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar miembro investigador</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <!-- <label for="descripcion_r">Descripción</label>
                            <input type="text" name="descripcion_r" value="{{$investigador->descripcion_r}}" class="form-control" placeholder="Escribe el texto*">
                            @if(old("id_investigador") == $investigador->id_investigador)
                                @error('descripcion_r') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif -->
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


