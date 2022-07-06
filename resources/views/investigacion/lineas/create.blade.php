

    <div class="modal fade" id="modal_lineas" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-linea.store') }}"  role="form" enctype="multipart/form-data">
          
        @csrf
            <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Agregar nueva linea</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <form action="">
                    <div class="row">
                        <div class="col-12">
                            <label for="date">Descripción</label>
                            <input type="text" name="descripcion_l" class="form-control{{$errors->has('descripcion_l') ? ' is-invalid' : ''}}" placeholder="Escribe el texto*">
                            @error('descripcion_l')<div class="alert alert-danger">{{$message}}</div>@enderror
                        </div>
                    </div>
                    <label for="date">Id Carrera</label>
                            <input type="text" name="id_carrera" class="form-control{{$errors->has('id_carrera') ? ' is-invalid' : ''}}" placeholder="Escribe el texto*">
                            @error('id_carrera')<div class="alert alert-danger">{{$message}}</div>@enderror
                        </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </div>
    </div>
</div>
