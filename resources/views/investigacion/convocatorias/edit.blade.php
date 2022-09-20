<div class="modal fade" id="modal-edit-convocatoria{{$convocatoria->id_convocatoria}}" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{route('investigacion-g-convocatoria.update', $convocatoria->id_convocatoria) }}"  role="form" enctype="multipart/form-data">
            @csrf
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$convocatoria->id_convocatoria}}" name="id_convocatoria">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Editar Convocatoria</h4>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="observaciones">Observaciones  <small class="text-danger">*</small> </label>
                            <input type="text" name="observaciones" value="{{$convocatoria->observaciones}}"class="form-control" placeholder="Convocatoria">
                            @if(old("id_convocatoria")==$convocatoria->id_convocatoria)
                                @error('observaciones') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-1">
                            <label for="fecha_inicio">Fecha inicio  <small class="text-danger">*</small> </label>
                            <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{$convocatoria->fecha_inicio}}" class="form-control">
                            {{$convocatoria->fecha_inicio}}
                            @if(old("id_convocatoria")==$convocatoria->id_convocatoria)
                                @error('fecha_inicio') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-1">
                            <label for="fecha_fin">Fecha fin  <small class="text-danger">*</small> </label>
                            <input type="date" name="fecha_fin" id="fecha_fin" value="{{$convocatoria->fecha_fin}}"class="form-control">
                            @if(old("id_convocatoria")==$convocatoria->id_convocatoria)
                                @error('fecha_fin') <span class="text-danger">{{ $message }}</span> @enderror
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
