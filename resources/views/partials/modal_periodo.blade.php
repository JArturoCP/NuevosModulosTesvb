<!-- Modal para seleccionar período -->
<div class="modal fade" id="selectPeriodModal" tabindex="-1" aria-labelledby="selectPeriodModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="selectPeriodModalLabel">Seleccionar Período</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('periodo.seleccionar') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="periodoSelect">Período</label>
                        <select name="periodo_id" id="periodoSelect" class="form-control">
                            @foreach(App\Models\GnralPeriodo::all() as $periodo)
                                <option value="{{ $periodo->id_periodo }}">{{ $periodo->periodo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Seleccionar</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

