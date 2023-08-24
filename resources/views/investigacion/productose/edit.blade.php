<div class="modal fade" id="modal-edit-producto{{ $producto->id_productose }}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jd-productose.update', $producto->id_productose) }}"  role="form" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="1" name="edicion">

            <input type="hidden" value="{{$producto->id_productose}}" name="id_productose">
            <input type="hidden" value="{{$producto->estado}}" name="estadoProducto">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar Producto</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="descripcion_pe">Descripción <small class="text-danger">*</small></label>
                            <input type="text" name="descripcion_pe" value="{{$producto->descripcion_pe}}" class="form-control" placeholder="Escribe el texto*">
                            @if(old("id_productose") == $producto->id_productose)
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
