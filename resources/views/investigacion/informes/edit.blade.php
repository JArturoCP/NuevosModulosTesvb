<div class="modal fade" id="modal-edit-informe{{$informe->id_informe}}" role="dialog" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Editar Datos de Informe</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <form method="POST" action="{{route('investigacion-jd-informe.update', $informe->id_informe)}}">
                    <input type="hidden" value="{{$informe->id_informe}}" name="id_informe">
                {{ csrf_field() }}
                {{method_field('PATCH')}}

                <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <label for="date">Fecha de Inicio</label>
                                <input type="date" class="datepicker" name="fecha_inicio" id="fecha_inicio" value={{$informe->fecha_inicio}} class="form-control" style="width: 100%; display: inline;">
                                @if(old('id_informe')==$informe->id_informe)
                                    @error('fecha_inicio') <div class="alert alert-danger">El campo fecha de inicio es obligatorio</div> @enderror
                                @endif
                            </div>
                            <div class="col-6">
                                <label for="date">Fecha Fin</label>
                                <input type="date" class="datepicker" name="fecha_fin" id="fecha_fin" value={{$informe->fecha_fin}} class="form-control" style="width: 100%; display: inline;">
                                @if(old('id_informe')==$informe->id_informe)
                                    @error('fecha_fin') <div class="alert alert-danger">El campo fecha fin es obligatorio</div> @enderror
                                @endif
                            </div>
                        </div>
                        <br>
                        <label for="id_tipo">Tipo  <small class="text-danger">*</small> </label>
                        <select name="id_tipo" class="form-control">
                            <option value="{{old('id_tipo') ?? $informe->id_tipo}}" selected disable>{{$informe->tipo->descripcion}}</option>
                            @foreach($tipos as $tipo)
                                <option value="{{$tipo->id_tipo}}">{{$tipo->descripcion}}</option>
                            @endforeach
                        </select>
                        @error('id_tipo') <div class="form-control alert alert-danger">El campo tipo es obligatorio</div> @enderror
                        <br>
                        <label for="descripcion">Descripción <small class="text-danger">*</small></label>
                        <textarea name="descripcion" class="form-control" id="descripcion" cols="50" rows="4">{{$informe->descripcion}}</textarea>
                        @if(old('id_informe')==$informe->id_informe)
                            @error('descripcion') <div class="alert alert-danger">El campo descripción es obligatorio</div> @enderror
                        @endif

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
