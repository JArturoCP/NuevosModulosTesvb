@php
    /*
     * Se obtienen todos los periodos ordenados cronológicamente.
     * Después se detecta el periodo actual por rango de fechas.
     */
    $todosPeriodos = \App\Models\GnralPeriodo::orderBy('fecha_inicio', 'asc')
        ->get()
        ->values();

    $hoy = \Carbon\Carbon::today();

    /*
     * Primero intenta detectar el periodo actual por el periodo guardado en sesión.
     * Esto es útil si el usuario ya seleccionó uno anteriormente.
     */
    $idPeriodoSesion = session('id_periodo') ?? session('periodo_id') ?? null;

    $indiceActual = false;

    if ($idPeriodoSesion) {
        $indiceActual = $todosPeriodos->search(function ($periodo) use ($idPeriodoSesion) {
            return (int) $periodo->id_periodo === (int) $idPeriodoSesion;
        });
    }

    /*
     * Si no hay periodo en sesión, se detecta por rango de fechas:
     * fecha_inicio <= hoy <= fecha_final.
     */
    if ($indiceActual === false) {
        $indiceActual = $todosPeriodos->search(function ($periodo) use ($hoy) {
            $fechaInicio = $periodo->fecha_inicio ?? null;
            $fechaFin = $periodo->fecha_final
                ?? $periodo->fecha_fin
                ?? $periodo->fecha_termino
                ?? null;

            if (!$fechaInicio || !$fechaFin) {
                return false;
            }

            try {
                return \Carbon\Carbon::parse($fechaInicio)->lte($hoy)
                    && \Carbon\Carbon::parse($fechaFin)->gte($hoy);
            } catch (\Exception $e) {
                return false;
            }
        });
    }

    /*
     * Si no encuentra periodo actual por sesión ni por rango,
     * toma como referencia el periodo con fecha_inicio más cercana a hoy.
     */
    if ($indiceActual === false) {
        $indiceActual = 0;
        $menorDiferencia = null;

        foreach ($todosPeriodos as $index => $periodo) {
            if (!$periodo->fecha_inicio) {
                continue;
            }

            try {
                $diferencia = abs(\Carbon\Carbon::parse($periodo->fecha_inicio)->diffInDays($hoy));

                if ($menorDiferencia === null || $diferencia < $menorDiferencia) {
                    $menorDiferencia = $diferencia;
                    $indiceActual = $index;
                }
            } catch (\Exception $e) {
                //
            }
        }
    }

    /*
     * Mostrar 2 anteriores + actual + 2 posteriores.
     * Si faltan anteriores, completa con posteriores.
     * Si faltan posteriores, completa con anteriores.
     */
    $inicio = $indiceActual - 2;
    $fin = $indiceActual + 2;

    if ($inicio < 0) {
        $fin = min($fin + abs($inicio), $todosPeriodos->count() - 1);
        $inicio = 0;
    }

    if ($fin > $todosPeriodos->count() - 1) {
        $inicio = max($inicio - ($fin - ($todosPeriodos->count() - 1)), 0);
        $fin = $todosPeriodos->count() - 1;
    }

    /*
     * Se muestran del más reciente al más antiguo.
     */
    $periodosDisponibles = $todosPeriodos
        ->slice($inicio, $fin - $inicio + 1)
        ->sortByDesc('fecha_inicio')
        ->values();

    /*
     * Periodo seleccionado:
     * primero sesión, si no existe, el periodo actual detectado.
     */
    $periodoActualDetectado = $todosPeriodos[$indiceActual] ?? null;
    $idPeriodoSeleccionado = $idPeriodoSesion ?? optional($periodoActualDetectado)->id_periodo;
@endphp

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

                        <select name="periodo_id"
                                id="periodoSelect"
                                class="form-control border-0 shadow-sm rounded-pill"
                                required>
                            @foreach($periodosDisponibles as $periodo)
                                <option value="{{ $periodo->id_periodo }}"
                                    {{ (int) $idPeriodoSeleccionado === (int) $periodo->id_periodo ? 'selected' : '' }}>
                                    {{ $periodo->periodo }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success btn-block shadow-sm rounded-pill mt-3">
                        Seleccionar
                    </button>
                </form>
            </div>

            <div class="modal-footer bg-light rounded-bottom">
                <button type="button" class="btn btn-secondary shadow-sm rounded-pill" data-dismiss="modal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<div aria-live="polite" aria-atomic="true" style="position: relative;">
    <div class="toast"
         id="updateToast"
         style="position: fixed; top: 20px; right: 20px; z-index: 1060;"
         data-delay="3000">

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
