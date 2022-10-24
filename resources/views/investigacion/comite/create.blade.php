<div class="modal fade" id="modal-comite" comitee="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('investigacion-jd-comite.store') }}"  comitee="form" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar miembro de comite</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="id_usuario">Investigador  <small class="text-danger">*</small> </label>
                            <select name="id_usuario" class="form-control">
                                @foreach($investigadores as $investigador)
                                    <option value="{{$investigador->user->id}}">{{$investigador->user->informacionPersonal->nombre ?? 'Sin nombre'}} - {{$investigador->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre }}</option>
                                @endforeach
                            </select>
                                @error('id_investigador') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-12 mt-1">
                            <label for="id_periodo">Periodo <small class="text-danger">*</small> </label>
                            <select name="id_periodo" class="form-control">
                                @foreach($periodos as $periodo)
                                    <option value="{{$periodo->id_periodo}}">{{$periodo->periodo}}</option>
                                @endforeach
                            </select>
                                @error('id_periodo') <span class="text-danger">{{ $message }}</span> @enderror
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


