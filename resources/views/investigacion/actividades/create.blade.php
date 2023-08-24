<div class="modal fade" id="modal-actividad-{{$mes['mes']}}" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-g-actividad.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">
            <input type="hidden" value="{{$protocolo->id_protocolo}}" name="id_protocolo">
            <input type="hidden" value="{{$mes['mes']}}" name="mes_modal">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Agregar Actividad</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-6">
                            <label for="f_inicial">Fecha Inicial  <small class="text-danger">*</small> </label>
                            <input type="text" name="f_inicial" class="form-control" value="{{$mes['f_inicio']}}" readonly>
                            @if(old("mode")=='create')
                                @error('f_inicial') <span class="text-danger">El campo fecha inicial es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-6">
                            <label for="f_final">Fecha Final  <small class="text-danger">*</small> </label>
                            <input type="text" name="f_final" class="form-control" value="{{$mes['f_fin']}}" readonly>
                            @if(old("mode")=='create')
                                @error('f_final') <span class="text-danger">El campo fecha final es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="monto_solicitado">Monto Solicitado <small class="text-danger"></small> </label>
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
                                @error('monto_solicitado') <span class="text-danger">El campo monto es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">
                            <label for="descripcion">Descripción <small class="text-danger">*</small> </label>
                            <textarea id="autocomplete{{$mes["codigo"]}}" name="descripcion" class="form-control" placeholder="Descripción">{{ old('descripcion') }}</textarea>
                            @if(old("mode")=='create')
                                @error('descripcion') <span class="text-danger">El campo descripción es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-1">

                            <label for="etiqueta">Evidencia Comprobatoria<small class="text-danger">*</small> </label>
                            <input maxlength="50" id="autocomplete{{$mes["codigo"]}}" name="etiqueta" class="form-control" placeholder="Evidencia" value="{{ old('Evidencia') }}">
                            @if(old("mode")=='create')
                                @error('etiqueta') <span class="text-danger">El campo evidencia es obligatorio</span> @enderror
                            @endif
                        </div>

                        <div class="col-12 mt-1">
                            <span>¿Actividad con colaboración?<small class="text-danger">*</small></span><br>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" value="0" id="no_colaboracion{{$mes["codigo"]}}" name="colaboracion">
                                <label class="form-check-label" for="no_colaboracion{{$mes["codigo"]}}">Sin colaboración</label><br>

                                <input class="form-check-input" type="radio" value="1" id="si_colaboracion{{$mes["codigo"]}}" name="colaboracion">
                                <label class="form-check-label" for="si_colaboracion{{$mes["codigo"]}}">Con colaboración</label>

                            </div>
                        @if(old("mode")=='create')
                                @error('act_colaboracion') <span class="text-danger">El campo actividad es obligatorio</span> @enderror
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
@push ("scripts")
    <script type="text/javascript">
        function validarExt()
        {
            var documento = document.getElementById("documento");
            var archivoRuta = documento.value;
            var extPermitidas = /(.pdf)$/i;

            if(!extPermitidas.exec(archivoRuta))
            {
                Swal.fire("Asegurate de haber seleccionado un archivo PDF");
                documento.value="";
                return false;
            }
            else
            {
                if(documento.files && documento.files[0])
                {
                    var visor = new FileReader();
                    visor.onload=function(e)
                    {
                        document.getElementById("visorArchivo").innerHTML=
                            '<embed src="'+e.target.result+'" width="500" height="500" >';
                    }
                    visor.readAsDataURL(archivoInput.files[0]);
                }
            }
        }
        $('.dropdown-toggle').dropdown()
    </script>
@endpush

