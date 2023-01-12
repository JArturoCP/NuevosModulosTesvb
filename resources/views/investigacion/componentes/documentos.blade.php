@if($propietario->documento)
    <!-- Si la instancia del propietario requiere evaluación, una ves asignada este documento no puede ser eliminado -->
    @if($evaluacion && $propietario->asignacionEvaluacion != null)
        <form method="POST" action="{{ route('investigacion-g-documento.download', $propietario->documento->id_documento) }}">
            {{ csrf_field() }}
            <button type="submit" class="btn btn-info mx-1 {{$class_boton ?? ''}}" title="Protocolo">
                <i class="far fa-file-pdf"></i>
            </button>
        </form>
    @else
        <div class=" dropdown">
            <button type="button" id="dropdownMenuButton-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-info mx-1 dropdown-toggle {{$class_boton ?? ''}}">
                <i class="far fa-file-pdf"></i>
            </button>


            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton-2">
                <form method="POST" action="{{ route('investigacion-g-documento.download', $propietario->documento->id_documento) }}">
                    {{ csrf_field() }}
                    <button type="submit" class="btn text-info dropdown-item" title="Descargar"><i class="far fa-file-pdf"></i>  Descargar</button>
                </form>
                <form  method="POST" action="{{ route('investigacion-g-documento.destroy', $propietario->documento->id_documento) }}" class="eliminar-documento">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button type="submit" class="btn text-danger dropdown-item" title="Eliminar"><i class="fas fa-trash-alt"></i>  Eliminar</button>
                </form>
            </div>
        </div>
    @endif
@else
    <button  data-toggle = "modal" data-target = "#{{$modal}}"  data-placement="bottom" title="Evidencia Comprobatoria" type="button" class="btn btn-info position-relative mx-1 {{$class_boton ?? ''}}">
        <i class="far fa-file-pdf">
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
        </i>
    </button>

    <div class="modal fade" id='{{$modal}}' role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Cargar Documento</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <form method="POST" action="{{ route('investigacion-g-documento.store') }}"  role="form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="{{$propietario_id}}" name="propietario_id">
                    <input type="hidden" value="{{$propietario_type}}" name="propietario_type">
                    <input type="hidden" value="{{class_basename($propietario)}}" name="propietario">
                    <div class="modal-body p-5">
                        <div class="row">
                            <div class="col-12">
                                <label for="formFileSm" class="form-label">Documento <small class="text-danger">*</small></label>
                                <input class="form-control-sm" accept=".pdf" id="documento" type="file" name="documento" onchange="return validarExt()"/>
                                <div id="visorArchivo">

                                </div>
                            </div>
                            @if(old("propietario_id") == $propietario_id)
                                @error('documento') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer border-white">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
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



