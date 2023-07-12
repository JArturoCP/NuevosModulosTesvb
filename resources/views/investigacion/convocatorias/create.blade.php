<div class="modal fade" id="modal-convocatoria" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-g-convocatoria.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Agregar Convocatoria</h4>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="observaciones">Observaciones  <small class="text-danger">*</small> </label>
                            <input type="text" name="observaciones" class="form-control" placeholder="Convocatoria">
                            @if(old("mode")=='create')
                                @error('observaciones') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-1">
                            <label for="fecha_inicio">Fecha Inicio  <small class="text-danger">*</small> </label>
                            <input type="date" name="fecha_inicio" class="form-control">
                            @if(old("mode")=='create')
                                @error('fecha_inicio') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-1">
                            <label for="fecha_fin">Fecha Fin  <small class="text-danger">*</small> </label>
                            <input type="date" name="fecha_fin" class="form-control">
                            @if(old("mode")=='create')
                                @error('fecha_fin') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        {{--@foreach ($estados as $estado)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="resultado_final" value="{{$estado->id_estado}}" {{old('resultado_final')==$estado->id_estado?"checked":""}}>
                            <label class="form-check-label" for="flexRadioDefault1">
                                {{$estado->desc_estado}}
                            </label>
                        </div>
                        @endforeach--}}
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
