@if(Session::has('createSubtema'))
    @php $datos_mat=session()->get("datos_materia") @endphp
    @php $subtemas=session()->get("datos_subtemas") @endphp
    @php $planUnidades=session()->get("unidades") @endphp
    @php $unidad=session()->get("unidad") @endphp


    <div class="modal fade" id="Addsubtemas" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <!-- Modal content-->
            <form method="POST" action="{{ route('plan-subtemas.store') }}">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Agregar Subtema</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="id_unidad" class="col-form-label">Unidad: {{$unidad->nombre}}</label>

                        </div>

                        <div class="form-group">
                            <label for="descripcion" class="col-form-label">Descripción</label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" required>
                        </div>


                        <input type="hidden" id="id_unidad"  name="id_unidad" value="{{$unidad->id_unidad}}">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Subtema</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push("scripts")
        <script type="text/javascript">
            $(document).ready(function (){
                $("#Addsubtema").modal('show');

                // Capturar el evento de cambio en el select y actualizar el campo oculto
                $('#id_unidad').change(function() {
                    $('#unidad_seleccionada').val($(this).val());
                });

                // Prevenir el cierre del modal cuando se interactúa con el select de unidades
                $('#id_unidad').on('click', function(event){
                    event.stopPropagation();
                });
            });
        </script>
    @endpush
@endif
