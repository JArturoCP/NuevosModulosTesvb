<div class="modal fade" id="modalGuardarDiagnostico" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('guardarDescripcionDiagnostico', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" method="POST">
                @csrf
                <input type="hidden" value="{{$id_encabezado}}" name="id_encabezado">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Guardar Descripción Diagnóstico</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="8" required placeholder="Resultados análisis Diagnóstico"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
