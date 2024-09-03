<div class="modal fade" id="open_modal_calificacion" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('fecha_calificacion.store') }}" role="form" enctype="multipart/form-data">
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
                                            <input style="width: 65%" type="text" id="f_inicio_cal" name="f_inicio" class="form-control datepicker {{$errors->has('f_inicio') ? 'is-invalid' : ''}}" placeholder="Selecciona Inicio de Pase de Calificación">
                                            {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('Selecciona Fin de Pase de Calificación') }}
                                            <input style="width: 65%" type="text" id="f_final_cal" name="f_final" class="form-control datepicker {{$errors->has('f_final') ? 'is-invalid' : ''}}" placeholder="Selecciona Fin de Pase de Calificación">
                                            {!! $errors->first('f_final', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('id_periodo', 'Periodo') }}
                                            <select style="width: 65%" name="id_periodo" id="periodo_select_cal" class="form-control">
                                                @foreach ($periodos as $periodo)
                                                    <option value="{{ $periodo->id_periodo }}" data-fecha="{{ $periodo->fecha_inicio }}">{{ $periodo->periodo }}</option>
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
    $(document).ready(function() {
        // Inicializar el datepicker para el campo de inicio
        $('#f_inicio_cal').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        }).on('changeDate', function(e) {
            // Obtener la fecha seleccionada en f_inicio
            var startDate = $('#f_inicio_cal').datepicker('getDate');
            // Establecer la fecha mínima seleccionada en f_inicio para el campo f_final
            $('#f_final_cal').datepicker('setStartDate', startDate);
            // Mostrar el datepicker de f_final automáticamente
            $('#f_final_cal').datepicker('show');
        });

        // Inicializar el datepicker para el campo de fin
        $('#f_final_cal').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true,
            startView: 1, // Comienza en la vista de días
            clearBtn: true // Añadir un botón para limpiar la selección
        });

        // Reasignar el setStartDate cada vez que se muestra el datepicker de f_final
        $('#f_final_cal').on('show', function(e) {
            var startDate = $('#f_inicio_cal').datepicker('getDate');
            $('#f_final_cal').datepicker('setStartDate', startDate);
        });

        // Seleccionar el período actual, el anterior y el siguiente basado en la fecha actual del dispositivo
        var options = $('#periodo_select_cal option');
        var currentDate = new Date();
        var closest = null;
        var closestIndex = -1;
        var closestDifference = Infinity;

        options.each(function(index) {
            var optionDate = new Date($(this).data('fecha'));
            // Calcular la diferencia en milisegundos
            var difference = Math.abs(currentDate - optionDate);
            // Comprobar si esta es la opción más cercana
            if (difference < closestDifference) {
                closestDifference = difference;
                closest = this;
                closestIndex = index;
            }
        });

        if (closest) {
            // Calcular los índices del anterior y siguiente periodos
            var previousIndex = Math.max(closestIndex - 1, 0);
            var nextIndex = Math.min(closestIndex + 1, options.length - 1);

            // Mostrar solo el anterior, el actual, y el siguiente
            var visibleOptions = options.slice(previousIndex, nextIndex + 1);
            $('#periodo_select_cal').empty().append(visibleOptions);
            $(closest).prop('selected', true);
        }
    });
</script>
