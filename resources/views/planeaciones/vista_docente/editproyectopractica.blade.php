<div class="modal fade" id="editPlanModal" tabindex="-1" role="dialog" aria-labelledby="editPlanModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPlanModalLabel">Editar Plan de Proyecto de Práctica</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPlanForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group d-none"> <!-- Ocultar el campo con d-none -->
                        <label for="id_unidad">Unidad</label>
                        <input type="number" class="form-control" id="id_unidad" name="id_unidad" required>
                    </div>
                    <div class="form-group d-none"> <!-- Ocultar el campo con d-none -->
                        <label for="grupo">Grupo</label>
                        <input type="number" class="form-control" id="grupo" name="grupo" required>
                    </div>
                    <div class="form-group">
                        <label for="Descripcion_p">Descripción</label>
                        <textarea class="form-control" id="Descripcion_p" name="Descripcion_p"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#editPlanModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Botón que abrió el modal
            var id = button.data('id'); // Extrae el ID del atributo data-id
            var unidad = button.data('unidad'); // Extrae la unidad
            var grupo = button.data('grupo'); // Extrae el grupo
            var descripcion = button.data('descripcion'); // Extrae la descripción

            var modal = $(this);
            modal.find('#id_unidad').val(unidad);
            modal.find('#grupo').val(grupo);
            modal.find('#Descripcion_p').val(descripcion);

            // Configura la acción del formulario para el ID correcto
            modal.find('form').attr('action', '{{ route('ProyectoPractica.update', '') }}/' + id);
        });
    });
</script>
