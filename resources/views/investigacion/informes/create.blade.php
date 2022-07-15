<div class="modal fade" id="modal-create-informe" role="dialog" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title">Crear un nuevo informe</h5>
                    <button type="button" id="button1" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <form method="POST" action="{{route('investigacion-jefe-de-departamento-informe.store')}}">
                <input type="hidden" name="id_informe">
                @csrf
                <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <label for="date">Fecha de inicio</label>
                                <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" style="width: 100%; display: inline;">
                                    @error('fecha_inicio') <div class="alert alert-danger">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6">
                                <label for="date">Fecha fin</label>
                                <input type="date" name="fecha_fin" id="fecha_fin"class="form-control" style="width: 100%; display: inline;">
                                    @error('fecha_fin') <div class="alert alert-danger">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <br>
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" id="descripcion" cols="50" rows="4"></textarea>
                            @error('descripcion') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="button1">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>