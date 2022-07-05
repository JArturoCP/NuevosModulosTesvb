     
     
    <div class="modal fade" id="modal_valores" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('valores.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo valor</h5>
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
                            <input type="text" name="descripcion_v" class="form-control{{$errors->has('descripcion_v') ? ' is-invalid' : ''}}" placeholder="Escribe el texto">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </div>
    </div>
</div>
