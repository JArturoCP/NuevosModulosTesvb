<div class="modal fade" id="modal_lineas" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-jd-linea.store') }}"  role="form" enctype="multipart/form-data">
            <input type="hidden" value="create" name="mode">
        @csrf
            <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Agregar Nueva Línea</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body p-5">
                <form action="">
                    <div class="row">
                        <div class="col-12">
                            <label for="date">Clave de la Línea<small class="text-danger">*</small> </label>
                            <input type="text" name="clave_linea" class="form-control" placeholder="Escribe el texto">
                            @if (old("mode")=='create')
                                @error('clave_linea')<div class="text-danger">El campo clave de la línea es obligatorio</div>@enderror
                            @endif
                        </div>
                        <div class="col-12">
                            <label for="date">Descripción<small class="text-danger">*</small> </label>
                            <input type="text" name="descripcion_l" class="form-control" placeholder="Escribe el texto">
                            @if (old("mode")=='create')
                                @error('descripcion_l')<div class="text-danger">El campo descripción es obligatorio</div>@enderror
                            @endif
                        </div>
                    </div>
                    <label for="date">Carrera<small class="text-danger">*</small> </label>
                    <select class="form-control" name="id_carrera" aria-label="Default select example">
                        <option value="" selected disable>Selecciona una carrera</option>
                        @foreach($carreras as $carrera)
                            <option value="{{$carrera->id_carrera}}">{{$carrera->nombre}}</option>
                        @endforeach
                    </select>
                    @if (old("mode")=='create')
                        @error('id_carrera')<div class="text-danger">El campo carrera es obligatorio</div>@enderror
                    @endif
                </form>
            </div>
            <div class="modal-footer border-white">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </div>
    </div>
</div>
