<div class="modal fade" id="modal-create-informe" role="dialog" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title">Crear un Nuevo Informe</h5>
                    <button type="button" id="button1" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <form method="POST" action="{{route('investigacion-jd-informe.store')}}">
                <input type="hidden" name="id_informe">
                @csrf
                <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <label for="date">Fecha de Inicio <small class="text-danger">*</small></label>
                                <input type="date" class="datepicker" name="fecha_inicio" id="fecha_inicio" class="form-control" style="width: 100%; display: inline;">
                                    @error('fecha_inicio') <div class="alert alert-danger">El campo fecha de inicio es obligatorio</div> @enderror
                            </div>
                            <div class="col-6">
                                <label for="date">Fecha Fin <small class="text-danger">*</small></label>
                                <input type="date" class="datepicker" name="fecha_fin" id="fecha_fin"class="form-control" style="width: 100%; display: inline;">
                                    @error('fecha_fin') <div class="alert alert-danger">El campo fecha fin es obligatorio</div> @enderror
                            </div>
                        </div>
                        <br>
                        <label for="id_tipo">Tipo  <small class="text-danger">*</small> </label>
                        <select name="id_tipo" class="form-control">
                            @foreach($tipos as $tipo)
                                <option value="{{$tipo->id_tipo}}">{{$tipo->descripcion}}</option>
                            @endforeach
                        </select>
                        @error('id_tipo') <div class="form-control alert alert-danger">El campo tipo es obligatorio</div> @enderror
                        <br>
                        <label for="descripcion">Descripción <small class="text-danger">*</small></label>
                        <textarea name="descripcion" class="form-control" id="descripcion" cols="50" rows="4"></textarea>
                            @error('descripcion') <div class=" alert alert-danger">El campo descripción es obligatorio</div> @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="button1">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
