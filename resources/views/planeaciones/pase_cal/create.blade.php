<div class="modal fade" id="open_modal_calificacion" role="dialog">
    <div class="modal-dialog">
        <form id="formCrearCalificacion"
              method="POST"
              action="{{ route('fecha_calificacion.store') }}"
              role="form"
              enctype="multipart/form-data">

            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar fechas de calificaciones</h4>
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
                                            {{ Form::label('Selecciona Inicio de Pase de Calificación') }}
                                            <input style="width: 65%"
                                                   type="text"
                                                   id="f_inicio_cal"
                                                   name="f_inicio"
                                                   class="form-control datepicker {{ $errors->has('f_inicio') ? 'is-invalid' : '' }}"
                                                   placeholder="Selecciona Inicio de Pase de Calificación"
                                                   required>
                                            {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>

                                        <div class="form-group">
                                            {{ Form::label('Selecciona Fin de Pase de Calificación') }}
                                            <input style="width: 65%"
                                                   type="text"
                                                   id="f_final_cal"
                                                   name="f_final"
                                                   class="form-control datepicker {{ $errors->has('f_final') ? 'is-invalid' : '' }}"
                                                   placeholder="Selecciona Fin de Pase de Calificación"
                                                   required>
                                            {!! $errors->first('f_final', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>

                                        <div class="form-group">
                                            {{ Form::label('id_periodo', 'Periodo') }}

                                            <select style="width: 65%"
                                                    name="id_periodo"
                                                    id="periodo_select_cal"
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
        const modalId = '#open_modal_calificacion';
        const formId = '#formCrearCalificacion';
        const selectId = '#periodo_select_cal';

        $('#f_inicio_cal').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        }).on('changeDate', function () {
            const startDate = $('#f_inicio_cal').datepicker('getDate');

            $('#f_final_cal').datepicker('setStartDate', startDate);
            $('#f_final_cal').datepicker('show');
        });

        $('#f_final_cal').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true,
            startView: 1,
            clearBtn: true
        });

        $('#f_final_cal').on('show', function () {
            const startDate = $('#f_inicio_cal').datepicker('getDate');
            $('#f_final_cal').datepicker('setStartDate', startDate);
        });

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

        function normalizarFechaInput(fecha) {
            if (!fecha) {
                return null;
            }

            fecha = fecha.toString().trim();

            let dia;
            let mes;
            let anio;

            /*
             * Formato yyyy-mm-dd o yyyy/mm/dd
             * Ejemplo: 2026-12-11
             */
            if (/^\d{4}[-\/]\d{2}[-\/]\d{2}$/.test(fecha)) {
                const partes = fecha.replace(/\//g, '-').split('-');

                anio = parseInt(partes[0], 10);
                mes = parseInt(partes[1], 10) - 1;
                dia = parseInt(partes[2], 10);
            }

            /*
             * Formato dd/mm/yyyy o dd-mm-yyyy
             * Ejemplo: 11/12/2026
             */
            else if (/^\d{2}[-\/]\d{2}[-\/]\d{4}$/.test(fecha)) {
                const partes = fecha.replace(/-/g, '/').split('/');

                dia = parseInt(partes[0], 10);
                mes = parseInt(partes[1], 10) - 1;
                anio = parseInt(partes[2], 10);
            } else {
                return null;
            }

            if (isNaN(dia) || isNaN(mes) || isNaN(anio)) {
                return null;
            }

            const fechaConstruida = new Date(anio, mes, dia);

            if (
                fechaConstruida.getFullYear() !== anio ||
                fechaConstruida.getMonth() !== mes ||
                fechaConstruida.getDate() !== dia
            ) {
                return null;
            }

            return fechaConstruida;
        }

        function filtrarPeriodosCincoCalificacion() {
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

            /*
             * Mostrar 2 anteriores + actual + 2 posteriores.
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

            const periodoActual = opcionesConFecha[indiceActual];

            if (periodoActual && select.find('option[value="' + periodoActual.id + '"]').length > 0) {
                select.val(periodoActual.id);
            }
        }

        $(formId).on('submit', function (event) {
            const fechaInicioValor = $('#f_inicio_cal').val();
            const fechaFinValor = $('#f_final_cal').val();
            const idPeriodo = $('#periodo_select_cal').val();

            if (!fechaInicioValor) {
                event.preventDefault();
                alert('Debe seleccionar la fecha de inicio de pase de calificación.');
                return false;
            }

            if (!fechaFinValor) {
                event.preventDefault();
                alert('Debe seleccionar la fecha de fin de pase de calificación.');
                return false;
            }

            if (!idPeriodo) {
                event.preventDefault();
                alert('Debe seleccionar un periodo.');
                return false;
            }

            const fechaInicio = normalizarFechaInput(fechaInicioValor);
            const fechaFin = normalizarFechaInput(fechaFinValor);

            if (!fechaInicio || !fechaFin) {
                event.preventDefault();
                alert('Las fechas seleccionadas no son válidas.');
                return false;
            }

            if (fechaFin <= fechaInicio) {
                event.preventDefault();
                alert('La fecha de fin debe ser mayor que la fecha de inicio.');
                return false;
            }
        });

        $('#f_final_cal').on('changeDate change', function () {
            const fechaInicioValor = $('#f_inicio_cal').val();
            const fechaFinValor = $('#f_final_cal').val();

            if (!fechaInicioValor || !fechaFinValor) {
                return;
            }

            const fechaInicio = normalizarFechaInput(fechaInicioValor);
            const fechaFin = normalizarFechaInput(fechaFinValor);

            if (fechaInicio && fechaFin && fechaFin <= fechaInicio) {
                alert('La fecha de fin debe ser mayor que la fecha de inicio.');
                $('#f_final_cal').val('');
            }
        });

        filtrarPeriodosCincoCalificacion();

        $(modalId).on('shown.bs.modal', function () {
            filtrarPeriodosCincoCalificacion();
        });
    });
</script>
