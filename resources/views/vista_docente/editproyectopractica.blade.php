{{--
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
                <!-- Formulario para editar -->
                <form action="{{ route('plan_proyecto_practicas.update', $plan->id_plan_proyecto_practica) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="id_unidad">Unidad</label>
                        <input type="number" class="form-control" id="id_unidad" name="id_unidad" value="{{ old('id_unidad', $plan->id_unidad) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="grupo">Grupo</label>
                        <input type="number" class="form-control" id="grupo" name="grupo" value="{{ old('grupo', $plan->grupo) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="Descripcion_p">Descripción</label>
                        <textarea class="form-control" id="Descripcion_p" name="Descripcion_p">{{ old('Descripcion_p', $plan->Descripcion_p) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </form>
            </div>
        </div>
    </div>
</div>
--}}
