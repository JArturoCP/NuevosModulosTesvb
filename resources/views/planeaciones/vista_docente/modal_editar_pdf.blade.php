<?php
$id_temario = session()->get('id_temario');
$grupo = session()->get('grupo');
?>
<div class="modal fade" id="modalEditarPDF" tabindex="-1" aria-labelledby="modalEditarPDFLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditarPDFLabel">Editar PDF Existente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('editar.pdf', ['id_temario' => $id_temario, 'grupo' => $grupo]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="editarPdfFile" class="form-label">Seleccionar nuevo archivo PDF</label>
                        <input type="file" class="form-control" id="editarPdfFile" name="pdf_file" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
