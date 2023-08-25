<div class="modal fade" id="modal_edit_lineas{{ $linea->id_linea}}" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST"  action="{{route('investigacion-jd-linea.update',$linea->id_linea)}}" role="form" enctype="multipart/form-data">
        <input type="hidden" value="{{$linea->id_linea}}" name="id_linea">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar línea</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-11">
                                <label for="cclave_linea">Clave de la Línea<small class="text-danger">*</small> </label>
                                {{ csrf_field() }}
                                {{ method_field('PATCH') }}
                                <input type="text" name="clave_linea" value="{{$linea->clave_linea}}" class="form-control" placeholder="Escribe el texto">
                                @if(old("id_linea") == $linea->id_linea)
                                    @error('clave_linea') <span class="text-danger">El campo clave de la línea es obligatorio</span> @enderror
                                @endif
                            </div>
                            <div class="col-11">
                                <label for="descripcion_l">Descripción<small class="text-danger">*</small> </label>
                                {{ csrf_field() }}
                                {{ method_field('PATCH') }}
                                <input type="text" name="descripcion_l" value="{{$linea->descripcion_l}}" class="form-control" placeholder="Escribe el texto">
                                @if(old("id_linea") == $linea->id_linea)
                                    @error('descripcion_l') <span class="text-danger">El campo descripción es obligatorio</span> @enderror
                                @endif
                            </div>
                            <div class="col-11">
                                <label for="date">Carrera<small class="text-danger">*</small> </label>
                                <select class="form-control" name="id_carrera" aria-label="Default select example">
                                    <option value="{{$linea->id_carrera}}" >{{$linea->carrera->nombre}}</option>
                                    @foreach($carreras as $carrera)
                                        <option value="{{$carrera->id_carrera}}">{{$carrera->nombre}}</option>
                                    @endforeach
                                </select>
                                @if (old("id_linea") == $linea->id_linea)
                                    @error('id_carrera')<div class="text-danger">El campo carrera es obligatorio</div>@enderror
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </div>
                </div>

        </form>
    </div>
</div>

