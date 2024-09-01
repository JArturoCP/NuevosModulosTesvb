<div class="modal fade" id="selectPeriodModal" tabindex="-1" aria-labelledby="selectPeriodModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-lg">
            <div class="modal-header bg-primary text-white rounded-top">
                <h5 class="modal-title" id="selectPeriodModalLabel">Seleccionar Período</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-light">
                <form id="selectPeriodForm" action="{{ route('periodo.seleccionar') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="periodoSelect">Período</label>
                        <select name="periodo_id" id="periodoSelect" class="form-control border-0 shadow-sm rounded-pill">
                            @foreach(App\Models\GnralPeriodo::orderBy('id_periodo', 'desc')->get() as $periodo)
                                <option value="{{ $periodo->id_periodo }}">{{ $periodo->periodo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-block shadow-sm rounded-pill mt-3">Seleccionar</button>
                </form>
            </div>
            <div class="modal-footer bg-light rounded-bottom">
                <button type="button" class="btn btn-secondary shadow-sm rounded-pill" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div aria-live="polite" aria-atomic="true" style="position: relative;">
    <div class="toast" id="updateToast" style="position: fixed; top: 20px; right: 20px; z-index: 1060;" data-delay="3000">
        <div class="toast-header">
            <strong class="mr-auto text-primary">Actualizando</strong>
            <small class="text-muted">Justo ahora</small>
            <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="toast-body">
            El período está siendo actualizado, por favor espere...
        </div>
    </div>
</div>

<script>
    document.getElementById('selectPeriodForm').addEventListener('submit', function(event) {
        event.preventDefault();

        var toast = $('#updateToast');
        toast.toast('show');

        setTimeout(() => {
            this.submit();
        }, 1000);
    });
</script>
