<div class="modal fade" id="open_modal_editVacaciones{{ $vacaciones->id_vacaciones }}" role="dialog">
    <div class="modal-dialog">
        <form id="formEditarVacaciones{{ $vacaciones->id_vacaciones }}"
              method="POST"
              action="{{ route('dias_vacaciones.update', $vacaciones->id_vacaciones) }}"
              role="form"
              enctype="multipart/form-data">

            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Modificar fechas de vacaciones</h4>
                </div>

                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="">
                            <div class="col-md-13">
                                @includeif('partials.errors')

                                <div class="card-body">
                                    @method('PATCH')
                                    @csrf

                                    <div class="box box-info padding-1">
                                        <div class="box-body">

                                            <div class="form-group">
                                                {{ Form::label('Inicio de Vacaciones') }}

                                                <input type="date"
                                                       name="fecha_inicio"
                                                       class="form-control{{ $errors->has('fecha_inicio') ? ' is-invalid' : '' }}"
                                                       placeholder="fecha_inicio"
                                                       value="{{ $vacaciones->f_inicio }}"
                                                       required>

                                                {!! $errors->first('fecha_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                            </div>

                                            <div class="form-group">
                                                {{ Form::label('Fin de vacaciones') }}

                                                <input type="date"
                                                       name="fecha_final"
                                                       class="form-control{{ $errors->has('fecha_final') ? ' is-invalid' : '' }}"
                                                       placeholder="fecha_final"
                                                       value="{{ $vacaciones->f_final }}"
                                                       required>

                                                {!! $errors->first('fecha_final', '<div class="invalid-feedback">:message</div>') !!}
                                            </div>

                                            <div class="form-group">
                                                {{ Form::label('id_periodo', 'Periodo') }}

                                                <select name="id_periodo"
                                                        id="periodo_select_edit_{{ $vacaciones->id_vacaciones }}"
                                                        class="form-control"
                                                        data-periodo-seleccionado="{{ $vacaciones->periodo->id_periodo ?? $vacaciones->id_periodo }}"
                                                        required>

                                                    @foreach ($periodos as $periodo)
                                                        <option value="{{ $periodo->id_periodo }}"
                                                                data-fecha="{{ $periodo->fecha_inicio }}"
                                                                data-fecha-fin="{{ $periodo->fecha_final ?? $periodo->fecha_fin ?? $periodo->fecha_termino ?? '' }}"
                                                            {{ (($vacaciones->periodo->id_periodo ?? $vacaciones->id_periodo) == $periodo->id_periodo) ? 'selected' : '' }}>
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

<script>
    $(document).ready(function () {
        const modalId = '#open_modal_editVacaciones{{ $vacaciones->id_vacaciones }}';
        const formId = '#formEditarVacaciones{{ $vacaciones->id_vacaciones }}';
        const selectId = '#periodo_select_edit_{{ $vacaciones->id_vacaciones }}';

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

        function filtrarPeriodosCincoEdit() {
            const select = $(selectId);
            const opcionesOriginales = select.data('periodos-originales');

            if (!opcionesOriginales) {
                return;
            }

            const valorSeleccionadoOriginal = select.data('periodo-seleccionado')
                ? select.data('periodo-seleccionado').toString()
                : select.val();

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

            /*
             * Mostrar siempre 5 cuando existan suficientes:
             * 2 anteriores + actual + 2 posteriores.
             * Si faltan anteriores, completa con posteriores.
             * Si faltan posteriores, completa con anteriores.
             */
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

            if (select.find('option[value="' + valorSeleccionadoOriginal + '"]').length > 0) {
                select.val(valorSeleccionadoOriginal);
            } else {
                const periodoActual = opcionesConFecha[indiceActual];

                if (periodoActual && select.find('option[value="' + periodoActual.id + '"]').length > 0) {
                    select.val(periodoActual.id);
                }
            }
        }

        $(formId).on('submit', function (event) {
            const fechaInicioValor = $(modalId).find('input[name="fecha_inicio"]').val();
            const fechaFinValor = $(modalId).find('input[name="fecha_final"]').val();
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

        $(modalId).find('input[name="fecha_final"]').on('change', function () {
            const fechaInicioValor = $(modalId).find('input[name="fecha_inicio"]').val();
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

        filtrarPeriodosCincoEdit();

        $(modalId).on('shown.bs.modal', function () {
            filtrarPeriodosCincoEdit();
        });
    });
</script>
