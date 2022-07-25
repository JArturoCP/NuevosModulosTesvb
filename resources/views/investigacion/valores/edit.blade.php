<div class="modal fade" id="modal-edit-valor{{ $valor->id_valor }}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jd-valor.update', $valor->id_valor) }}"  role="form" enctype="multipart/form-data">
            
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$valor->id_valor}}" name="id_valor">
            
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar valor</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="descripcion_a">Descripción <small class="text-danger">*</small></label>
                            <input type="text" name="descripcion_v" value="{{$valor->descripcion_v}}" class="form-control" placeholder="Escribe el texto*">
                            @if(old("id_valor") == $valor->id_valor)
                                @error('descripcion_v') <span class="text-danger">{{ $message }}</span> @enderror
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