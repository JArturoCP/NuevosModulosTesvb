<div class="modal fade" id="modal-convocatoria" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-g-convocatoria.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Agregar Convocatoria</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="observaciones">Descripción de la convocatoria  <small class="text-danger">*</small> </label>
                            <input type="text" name="observaciones" class="form-control" placeholder="Agregar descripción">
                            @if(old("mode")=='create')
                                @error('observaciones') <span class="text-danger">Campo descripción de convocatoria es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-8 mt-1 input-group date datepicker" id="datepicker">
                            <label for="fecha_inicio">Fecha Inicio <small class="text-danger">*</small></label>
                            <input type="text" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}">
                            @if(old("mode")=='create')
                                @error('fecha_inicio') <span class="text-danger">El campo fecha inicio es obligatorio</span> @enderror
                            @endif
                            <span class="input-group-append">
                            <span class="input-group-text bg-light d-block">
                                <i class="fa fa-calendar"></i>
                            </span>
                            </span>
                        </div>

                        <div class="col-8 mt-1 input-group date datepicker" id="datepicker">
                            <label for="fecha_fin">Fecha Fin <small class="text-danger">*</small></label>
                            <input type="text" name="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}">
                            @if(old("mode")=='create')
                                @error('fecha_fin') <span class="text-danger">El campo fecha fin es obligatorio</span> @enderror
                            @endif
                            <span class="input-group-append">
                            <span class="input-group-text bg-light d-block">
                                <i class="fa fa-calendar"></i>
                            </span>
                            </span>
                        </div>


                        <div class="col-12 mt-1">
                            <label for="fecha_inicio">Tipo Convocatoria  <small class="text-danger">*</small></label>
                            @foreach($allestados as $itemestado)
                                @csrf
                                <div class="form-check text-center"></div>
                                <input type="radio" class="form-check=input" name="id_estado" value="{{$itemestado->id_estado}} " {{old('id_estado')==$itemestado->id_estado?"checked":""}}>

                                <label for="flexRadioDefaul1" class="form-check-label">
                                    {{$itemestado->desc_estado}}
                                </label>
                            @endforeach
                            @error('id_estado') <span class="text-danger"><br>El campo tipo convocatoria es obligatorio</span> @enderror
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
