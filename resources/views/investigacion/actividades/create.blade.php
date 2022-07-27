<div class="modal fade" id="modal-actividad" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-g-actividad.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">
            <input type="hidden" value="{{$protocolo->id_protocolo}}" name="id_protocolo">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Agregar Actividad</h4>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-6">
                            <label for="f_inicial">Fecha inicial  <small class="text-danger">*</small> </label>
                            <input type="date" name="f_inicial" class="form-control" value="{{ old('f_inicial') }}">
                            @if(old("mode")=='create')
                                @error('f_inicial') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6">
                            <label for="f_final">Fecha final  <small class="text-danger">*</small> </label>
                            <input type="date" name="f_final" class="form-control" value="{{ old('f_final') }}">
                            @if(old("mode")=='create')
                                @error('f_final') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="monto_solicitado">Monto solicitado <small class="text-danger">*</small> </label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input type="number" name="monto_solicitado" class="form-control" value="{{ old('monto_solicitado') }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">.00</span>
                                </div>
                            </div>
                            @if(old("mode")=='create')
                                @error('monto_solicitado') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="descripcion">Descripción <small class="text-danger">*</small> </label>
                            <textarea name="descripcion" class="form-control" placeholder="Descripción">{{ old('descripcion') }}</textarea>
                            @if(old("mode")=='create')
                                @error('descripcion') <span class="text-danger">{{ $message }}</span> @enderror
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