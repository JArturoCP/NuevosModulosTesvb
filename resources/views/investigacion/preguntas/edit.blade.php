<div class="modal fade" id="preguntas_edit" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Editar pregunta</h4>

            </div>
            <div class="modal-body">
                <form action="{{ route('preguntas-informe.update', $pregunta->id_pregunta) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="descripcion">Descripción:</label>
                        <input type="text" name="descripcion" id="descripcion" class="form-control" value="{{ $pregunta->descripcion }}" required>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
            </form>
        </div>
    </div>
</div>
