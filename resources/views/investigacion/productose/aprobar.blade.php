<div class="modal fade" id="modal-aprobar-producto{{ $producto->id_productose }}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jd-productose.update', $producto->id_productose) }}"  role="form" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="2" name="edicion">
            <input type="hidden" value="{{$producto->id_productose}}" name="mode_aprueba_producto">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Aprobar Producto</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="fundamento{{$producto->id_productose}}">Fundamento<small class="text-danger">*</small></label>
                            <textarea id="fundamento{{$producto->id_productose}}" name="fundamento" class="form-control" placeholder="Escribe el fundamento*">{{old("fundamento")}}</textarea>
                            @if(old("mode_aprueba_producto") == $producto->id_productose)
                                @error('fundamento') <span class="text-danger">El campo fundamento es obligatorio</span> @enderror
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div>Veredicto</div>
                            <div class="form-check">
                            <input id="si_aprobado{{$producto->id_productose}}" type="radio" name="veredicto" value="1" class="form-check-input">
                            <label for="si_aprobado{{$producto->id_productose}}" class="form-check-label">Aprobado<small class="text-danger">*</small></label>
                            </div>
                            <div class="form-check">
                                <input id="no_aprobado{{$producto->id_productose}}" type="radio" name="veredicto" value="0" class="form-check-input" >
                                <label for="no_aprobado{{$producto->id_productose}}" class="form-check-label">Rechazado<small class="text-danger">*</small></label>
                            </div>
                            @if(old("mode_aprueba_producto") == $producto->id_productose)
                                @error('veredicto') <span class="text-danger">El campo veredicto es obligatorio</span> @enderror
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
