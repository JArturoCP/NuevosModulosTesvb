<div class="modal fade" id="open_modal_vacaciones" role="dialog">
    <div class="modal-dialog">
        <form id="formCrearVacaciones"
              method="POST"
              action="{{ route('dias_vacaciones.store') }}"
              role="form"
              enctype="multipart/form-data">

            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar fechas de Vacaciones</h4>
                </div>

                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                @csrf

                                <div class="box box-info padding-1">
                                    <div class="box-body">

                                        <div class="form-group">
                                            {{ Form::label('Selecciona Inicio De Vacaciones') }}
                                            <input style="width: 65%"
                                                   type="text"
                                                   id="f_inicio"
                                                   name="f_inicio"
                                                   class="form-control datepicker {{ $errors->has('f_inicio') ? 'is-invalid' : '' }}"
                                                   placeholder="Selecciona Inicio de Vacaciones"
                                                   required>

                                            {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>

                                        <div class="form-group">
                                            {{ Form::label('Selecciona Fin Vacaciones') }}
                                            <input style="width: 65%"
                                                   type="text"
                                                   id="f_final"
                                                   name="f_final"
                                                   class="form-control datepicker {{ $errors->has('f_final') ? 'is-invalid' : '' }}"
                                                   placeholder="Selecciona Fin Vacaciones"
                                                   required>

                                            {!! $errors->first('f_final', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>

                                        <div class="form-group">
                                            {{ Form::label('id_periodo', 'Periodo') }}

                                            <select style="width: 65%"
                                                    name="id_periodo"
                                                    id="periodo_select"
                                                    class="form-control"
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
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        const modalId = '#open_modal_vacaciones';
        const formId = '#formCrearVacaciones';
        const selectId = '#periodo_select';

        /*
         * Inicializar datepicker.
         */
        $(modalId).find('.datepicker').datepicker({
            format: 'yyyy/mm/dd',
            autoclose: true,
            todayHighlight: true
        });

        /*
         * Guardar opciones originales del combo.
         */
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

        function filtrarPeriodosCinco() {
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

            /*
             * Busca el periodo actual por rango:
             * fecha_inicio <= hoy <= fecha_fin.
             */
            let indiceActual = opcionesConFecha.findIndex(function (item) {
                return item.fechaFin
                    && item.fechaInicio <= hoy
                    && hoy <= item.fechaFin;
            });

            /*
             * Si no encuentra periodo actual por rango,
             * toma el periodo cuya fecha de inicio esté más cerca de hoy.
             */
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

            /*
             * Mostrar 2 anteriores + actual + 2 posteriores.
             */
            let inicio = indiceActual - 2;
            let fin = indiceActual + 2;

            /*
             * Si no hay suficientes anteriores, completa con posteriores.
             * Si no hay suficientes posteriores, completa con anteriores.
             */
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

        /*
         * Validar fechas antes de guardar.
         */
        $(formId).on('submit', function (event) {
            const fechaInicioValor = $(modalId).find('input[name="f_inicio"]').val();
            const fechaFinValor = $(modalId).find('input[name="f_final"]').val();
            const idPeriodo = $(modalId).find('select[name="id_periodo"]').val();

            if (!fechaInicioValor) {
                event.preventDefault();
                alert('Debe seleccionar la fecha de inicio de vacaciones.');
                return false;
            }

            if (!fechaFinValor) {
                event.preventDefault();
                alert('Debe seleccionar la fecha de fin de vacaciones.');
                return false;
            }

            if (!idPeriodo) {
                event.preventDefault();
                alert('Debe seleccionar un periodo.');
                return false;
            }

            const fechaInicio = new Date(fechaInicioValor.replace(/\//g, '-'));
            const fechaFin = new Date(fechaFinValor.replace(/\//g, '-'));

            if (fechaFin <= fechaInicio) {
                event.preventDefault();
                alert('La fecha de fin debe ser mayor que la fecha de inicio.');
                return false;
            }
        });

        /*
         * Validación inmediata al cambiar fecha final.
         */
        $(modalId).find('input[name="f_final"]').on('change', function () {
            const fechaInicioValor = $(modalId).find('input[name="f_inicio"]').val();
            const fechaFinValor = $(this).val();

            if (!fechaInicioValor || !fechaFinValor) {
                return;
            }

            const fechaInicio = new Date(fechaInicioValor.replace(/\//g, '-'));
            const fechaFin = new Date(fechaFinValor.replace(/\//g, '-'));

            if (fechaFin <= fechaInicio) {
                alert('La fecha de fin debe ser mayor que la fecha de inicio.');
                $(this).val('');
            }
        });

        filtrarPeriodosCinco();

        $(modalId).on('shown.bs.modal', function () {
            filtrarPeriodosCinco();
        });
    });
</script>
