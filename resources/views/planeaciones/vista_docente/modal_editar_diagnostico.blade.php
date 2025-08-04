<div class="modal fade" id="modalEditarDiagnostico" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('actualizarDescripcionDiagnostico', ['id_temario' => $id_temario, 'grupo' => $grupo, 'id_encabezado' => $planEncabezado[0]->id_encabezado]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Editar Descripción Diagnóstico</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        @if($descripciondiagnostico)
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="5" required>{{ $descripciondiagnostico->descripcion }}</textarea>
                        @else
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="5" required>{{old('descripcion') }}</textarea>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
