<div class="modal fade" id="modal-comite" comitee="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('investigacion-jd-comite.store') }}"  comitee="form" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar Miembro de Comité</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <input type="hidden" class="id_investigador" name="id_investigador">

                            <label for="id_usuario">Investigador  <small class="text-danger">*</small> </label>
                          {{--}}  <select name="id_usuario" class="form-control">
                                @foreach($investigadores as $investigador)
                                    <option value="{{$investigador->user->id}}">{{$investigador->user->informacionPersonal->nombre ?? 'Sin nombre'}} - {{$investigador->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre }}</option>
                                @endforeach
                            </select>--}}

                            <label for="id_usuario">Buscar Investigador <small class="text-danger">*</small> </label>
                            <input  id="inputIdInvestigador"  name="id_usuario2" class="form-control" placeholder="Buscar" type="text"></input>

                                @error('id_investigador') <span class="text-danger">El campo de investigador es obligatorio</span> @enderror
                        </div>
                        <h3>
                            <label>Vigencia</label>
                        </h3>

                        <div class="col-12 mt-2 mt-2 input-group date datepicker" id="datepicker">
                            <label for="vigencia_inicio">Inicio de Vigencia<small class="text-danger">*</small> </label>
                            <input type="text" name="vigencia_inicio"  class="form-control" placeholder="Inicio de Vigencia" value="{{old('vigencia_inicio') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('vigencia_inicio') <span class="text-danger">El campo inicio vigencia es obligatorio</span> @enderror
                            @endif
                            <span class="input-group-append">
                        <span class="input-group-text bg-light d-block">
                            <i class="fa fa-calendar"></i>
                        </span>
                        </span>
                        </div>


                        <div class=" col-12 mt-2 mt-2 input-group date datepicker" id="datepicker">
                            <label for="vigencia_fin">Fin de la Vigencia<small class="text-danger">*</small> </label>
                            <input type="text" name="vigencia_fin"  class="form-control" placeholder="Fin de la Vigencia" value="{{old('vigencia_fin') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('vigencia_fin') <span class="text-danger">El campo fin de la vigencia es obligatorio</span> @enderror
                            @endif
                                        <span class="input-group-append">
                        <span class="input-group-text bg-light d-block">
                            <i class="fa fa-calendar"></i>
                        </span>
                        </span>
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
@push("scripts")
<script type="text/javascript">
    var datarscInvestigador  ={!!$investigadores!!};

    //console.log(datasrcInvestigador);
    const input_Investigador = new Autocomplete(document.getElementById('inputIdInvestigador'), {
        onSelectItem: ({label, value}) => {
            $('.id_investigador').val(value);
            //console.log("user selected:", label, value);
        },
        data: datasrcInvestigador,
        //showValue: true,
    });
</script>
@endpush
