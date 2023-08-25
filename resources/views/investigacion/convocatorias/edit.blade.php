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
                        <h5 class="modal-title">Editar Convocatoria</h5>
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
                                @error('observaciones') <span class="text-danger">El campo observaciones es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-1">
                            <label for="fecha_inicio">Fecha Inicio  <small class="text-danger">*</small> </label>
                            <input type="date" class="datepicker" name="fecha_inicio" id="fecha_inicio" value="{{$convocatoria->fecha_inicio}}" class="form-control">
                            @if(old("id_convocatoria")==$convocatoria->id_convocatoria)
                                @error('fecha_inicio') <span class="text-danger">El campo fecha inicio es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-1">
                            <label for="fecha_fin">Fecha Fin  <small class="text-danger">*</small> </label>
                            <input type="date" class="datepicker" name="fecha_fin" id="fecha_fin" value="{{$convocatoria->fecha_fin}}"class="form-control">
                            @if(old("id_convocatoria")==$convocatoria->id_convocatoria)
                                @error('fecha_fin') <span class="text-danger">El campo fecha fin es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="id_estado">Estado Convocatoria  <small class="text-danger">*</small> </label>
                            @foreach($allestados as $itemestado)
                                @csrf
                                <div class="form-check"></div>
                                <input type="radio" class="form-check-input" id="id_estado" name="id_estado" value="{{ $itemestado->id_estado }}" {{ $convocatoria->id_estado == $itemestado->id_estado ? 'checked' : '' }}>
                                <label for="flexRadioDefaul1" class="form-check-label">{{--{{old('comentarios')?old('comentarios'):($protocolo->asignacionEvaluacion->evaluacion?$protocolo->asignacionEvaluacion->evaluacion->comentario:"")}}--}}
                                    {{$itemestado->desc_estado}}
                                </label>
                            @endforeach
                            @error('id_estado') <span class="text-danger"><br>El campo estado convocatoria es obligatorio</span> @enderror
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
