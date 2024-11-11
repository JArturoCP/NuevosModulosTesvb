<div class="modal fade" id="modalPDF" tabindex="-1" role="dialog" aria-labelledby="modalPDFLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPDFLabel">Cargar/Editar Archivo PDF</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formPDF" action="{{ route('guardarPDF') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id_temario" id="id_temario" value="{{ $datos_mat[0]->id_temario }}">
                    <div class="form-group">
                        <label for="enlace">Selecciona un archivo PDF</label>
                        <input type="file" class="form-control" id="enlace" name="enlace" accept="application/pdf" required>
                    </div>
                    <button type="submit" class="btn btn-success">Guardar PDF</button>
                </form>
            </div>
        </div>
    </div>
</div>
