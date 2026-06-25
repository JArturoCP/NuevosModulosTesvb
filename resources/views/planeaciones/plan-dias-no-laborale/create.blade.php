<div class="modal fade" id="open_modal_add_e" tabindex="-1" role="dialog" aria-labelledby="modalDiasNoLaboralesLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 650px; width: calc(100% - 30px); margin: 30px auto;">
        <form id="formCrearDiaNoLaboral"
              method="POST"
              action="{{ route('plan-dias-no-laborale.store') }}"
              role="form"
              enctype="multipart/form-data">

            @csrf

            <div class="modal-content" style="border-radius: 8px; overflow: hidden;">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalDiasNoLaboralesLabel">
                        Agregar días no laborales
                    </h4>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" style="padding: 25px 35px; overflow-x: hidden;">
                    @includeif('partials.errors')

                    <div class="form-group" style="width: 100%; margin-bottom: 22px;">
                        {{ Form::label('fecha', 'Selecciona día no laboral') }}

                        <input type="text"
                               id="fecha_no_laboral"
                               name="fecha"
                               class="form-control {{ $errors->has('fecha') ? 'is-invalid' : '' }}"
                               placeholder="Selecciona día no laboral"
                               style="width: 100%; max-width: 100%; box-sizing: border-box;"
                               required>

                        {!! $errors->first('fecha', '<div class="invalid-feedback">:message</div>') !!}
                    </div>

                    <div class="form-group" style="width: 100%; margin-bottom: 22px;">
                        {{ Form::label('id_periodo', 'Periodo') }}

                        <select name="id_periodo"
                                id="periodo_select_laboral"
                                class="form-control"
                                style="width: 100%; max-width: 100%; box-sizing: border-box;"
                                required>
                            @foreach ($periodos as $periodo)
                                <option value="{{ $periodo->id_periodo }}"
                                        data-fecha="{{ $periodo->fecha_inicio }}"
                                        data-fecha-fin="{{ $periodo->fecha_final ?? $periodo->fecha_fin ?? $periodo->fecha_termino ?? '' }}">
                                    {{ $periodo->periodo }}
                                </option>
                            @endforeach
                        </select>

                        {!! $errors->first('id_periodo', '<div class="invalid-feedback">:message</div>') !!}
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Guardar
                    </button>

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Cerrar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
    function abrirModalDiasNoLaborales() {
        const modal = $('#open_modal_add_e');

        if (modal.length === 0) {
            alert('No se encontró el modal open_modal_add_e. Revisa que el create.blade.php esté incluido en el index.');
            return;
        }

        modal.modal('show');
    }

    $(document).ready(function () {
        const modalId = '#open_modal_add_e';
        const formId = '#formCrearDiaNoLaboral';
        const selectId = '#periodo_select_laboral';
        const inputFechaId = '#fecha_no_laboral';

        if ($.fn.datepicker) {
            $(inputFechaId).datepicker({
                format: 'yyyy/mm/dd',
                autoclose: true,
                todayHighlight: true
            });
        }

        const selectPeriodo = $(selectId);

        if (!selectPeriodo.data('periodos-originales')) {
            selectPeriodo.data('periodos-originales', selectPeriodo.find('option').clone());
        }

        function normalizarFechaPeriodo(fecha) {
            if (!fecha) {
                return null;
            }

            const fechaNormalizada = fecha.toString().replace(/\//g, '-');
            const partes = fechaNormalizada.split('-');

            if (partes.length < 3) {
                return null;
            }

            const anio = parseInt(partes[0], 10);
            const mes = parseInt(partes[1], 10) - 1;
            const dia = parseInt(partes[2], 10);

            if (isNaN(anio) || isNaN(mes) || isNaN(dia)) {
                return null;
            }

            return new Date(anio, mes, dia);
        }

        function filtrarPeriodosCincoLaboral() {
            const select = $(selectId);
            const opcionesOriginales = select.data('periodos-originales');

            if (!opcionesOriginales) {
                return;
            }

            const opciones = opcionesOriginales.clone().toArray();

            const opcionesConFecha = opciones
                .map(function (option) {
                    const optionJq = $(option);

                    return {
                        option: option,
                        id: optionJq.val(),
                        fechaInicio: normalizarFechaPeriodo(optionJq.data('fecha')),
                        fechaFin: normalizarFechaPeriodo(optionJq.data('fecha-fin'))
                    };
                })
                .filter(function (item) {
                    return item.fechaInicio !== null;
                })
                .sort(function (a, b) {
                    return a.fechaInicio - b.fechaInicio;
                });

            if (opcionesConFecha.length === 0) {
                return;
            }

            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);

            let indiceActual = opcionesConFecha.findIndex(function (item) {
                return item.fechaFin
                    && item.fechaInicio <= hoy
                    && hoy <= item.fechaFin;
            });

            if (indiceActual === -1) {
                let menorDiferencia = Infinity;

                opcionesConFecha.forEach(function (item, index) {
                    const diferencia = Math.abs(hoy - item.fechaInicio);

                    if (diferencia < menorDiferencia) {
                        menorDiferencia = diferencia;
                        indiceActual = index;
                    }
                });
            }

            let inicio = indiceActual - 2;
            let fin = indiceActual + 2;

            if (inicio < 0) {
                fin = Math.min(fin + Math.abs(inicio), opcionesConFecha.length - 1);
                inicio = 0;
            }

            if (fin > opcionesConFecha.length - 1) {
                inicio = Math.max(inicio - (fin - (opcionesConFecha.length - 1)), 0);
                fin = opcionesConFecha.length - 1;
            }

            const opcionesVisibles = opcionesConFecha.slice(inicio, fin + 1);

            select.empty();

            opcionesVisibles.forEach(function (item) {
                select.append($(item.option).clone());
            });

            const periodoActual = opcionesConFecha[indiceActual];

            if (periodoActual && select.find('option[value="' + periodoActual.id + '"]').length > 0) {
                select.val(periodoActual.id);
            }
        }

        $(formId).on('submit', function (event) {
            const fecha = $(inputFechaId).val();
            const idPeriodo = $(selectId).val();

            if (!fecha) {
                event.preventDefault();
                alert('Debe seleccionar el día no laboral.');
                return false;
            }

            if (!idPeriodo) {
                event.preventDefault();
                alert('Debe seleccionar un periodo.');
                return false;
            }
        });

        filtrarPeriodosCincoLaboral();

        $(modalId).on('shown.bs.modal', function () {
            filtrarPeriodosCincoLaboral();
        });
    });
</script>
