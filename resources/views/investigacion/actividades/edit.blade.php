
<div class="modal fade" id="modal-edit{{ $actividad->id_actividad}}" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-g-actividad.update', $actividad->id_actividad) }}"  role="form" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$actividad->id_actividad}}" name="id_actividad">
            <input type="hidden" value="{{$mes["mes"]}}" name="mes">


            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Editar Actividad</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-6">
                            <label for="f_inicial">Fecha Inicial  <small class="text-danger">*</small> </label>
                            <input type="date" class="datepicker" name="f_inicial" class="form-control" value="{{ old('f_inicial') ?? $actividad->f_inicial}}"  readonly>
                            @if(old("id_actividad")==$actividad->id_actividad)
                                @error('f_inicial') <span class="text-danger">El campo fecha inicial es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-6">
                            <label for="f_final">Fecha Final  <small class="text-danger">*</small> </label>
                            <input type="date" class="datepicker" name="f_final" class="form-control" value="{{ old('f_final') ?? $actividad->f_final}}" readonly>
                            @if(old("id_actividad")==$actividad->id_actividad)
                                @error('f_final') <span class="text-danger">El campo fecha final es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="monto_solicitado">Monto Solicitado <small class="text-danger">*</small> </label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input type="number" name="monto_solicitado" class="form-control" value="{{ old('monto_solicitado') ?? $actividad->monto_solicitado}}">
                                <div class="input-group-append">
                                    <span class="input-group-text">.00</span>
                                </div>
                            </div>
                            @if(old("id_actividad")==$actividad->id_actividad)
                                @error('monto_solicitado') <span class="text-danger">El campo monto es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="descripcion">Descripción <small class="text-danger">*</small> </label>
                            <textarea id="autocomplete-edit{{$actividad->id_actividad}}" name="descripcion" class="form-control" placeholder="Descripción">{{ old('descripcion') ?? $actividad->descripcion}}</textarea>
                            @if(old("id_actividad")==$actividad->id_actividad)
                                @error('descripcion') <span class="text-danger">El campo descripción es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="etiqueta">Evidencia Comprobatoria<small class="text-danger">*</small> </label>
                            <input id="autocomplete{{$mes["codigo"]}}" name="etiqueta" class="form-control" placeholder="Evidencia" value="{{old('etiqueta') ?? $actividad->etiqueta }}">
                            @if(old("id_actividad")==$actividad->id_actividad)
                                @error('etiqueta') <span class="text-danger">El campo evidencia es obligatorio</span> @enderror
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
@push("scripts")
    <script type="text/javascript">
        var datasrc = [
                @foreach($actividades_lista as $actividad_lista)
            {label: '{{$actividad_lista->descripcion}}', value: '{{$actividad_lista->descripcion}}'},
            @endforeach
        ]
        const ac_edit{{$actividad->id_actividad}} = new Autocomplete(document.getElementById('autocomplete-edit{{$actividad->id_actividad}}'), {
            data: datasrc
        });
    </script>
@endpush
