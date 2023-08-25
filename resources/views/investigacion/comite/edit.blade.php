<div class="modal fade" id="modal-edit-investigador{{ $investigador->id_ivestigador }}" investigadore="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jd-comite.update', $investigador->id_investigador) }}"  investigadore="form" enctype="multipart/form-data">

            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$investigador->id_investigador}}" name="id_investigador">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar Miembro del Comite</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-6 mt-1">
                            <label for="vigencia_inicio">Inicio de Vigencia  <small class="text-danger">*</small> </label>
                            <input type="date" class="datepicker" name="vigencia_inicio" id="vigencia_inicio" value="{{$investigador->vigencia_inicio}}" class="form-control">
                            @if(old("id_investigador")==$investigador->id_ivestigador)
                                @error('vigencia_inicio') <span class="text-danger">El campo inicio de vigencia es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-1">
                            <label for="vigencia_fin">Fin de la Vigencia <small class="text-danger">*</small> </label>
                            <input type="date" class="datepicker" name="vigencia_fin" id="vigencia_fin" value="{{$investigador->vigencia_fin}}"class="form-control">
                            @if(old("id_investigador")==$investigador->id_ivestigador)
                                @error('vigencia_fin') <span class="text-danger">El campo fin de la vigencia es obligatorio</span> @enderror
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


