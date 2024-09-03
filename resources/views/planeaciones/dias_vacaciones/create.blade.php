<div class="modal fade" id="open_modal_vacaciones" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('dias_vacaciones.store') }}" role="form" enctype="multipart/form-data">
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
                                            {{ Form::label('Selecciona Inicio de Vacaciones') }}
                                            <input style="width: 65%" type="text" id="f_inicio" name="f_inicio" class="form-control datepicker {{$errors->has('f_inicio') ? 'is-invalid' : ''}}" placeholder="Selecciona Inicio de Vacaciones">
                                            {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('Selecciona Fin Vacaciones') }}
                                            <input style="width: 65%" type="text" id="f_final" name="f_final" class="form-control datepicker {{$errors->has('f_final') ? 'is-invalid' : ''}}" placeholder="Selecciona Fin Vacaciones">
                                            {!! $errors->first('f_final', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('id_periodo', 'Periodo') }}
                                            <select style="width: 65%" name="id_periodo" id="periodo_select" class="form-control">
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
        $('#f_inicio').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        }).on('changeDate', function(e) {
            // Obtener la fecha seleccionada en f_inicio
            var startDate = $('#f_inicio').datepicker('getDate');
            // Establecer la fecha mínima seleccionada en f_inicio para el campo f_final
            $('#f_final').datepicker('setStartDate', startDate);
            // Abrir el datepicker de f_final automáticamente cuando se selecciona una fecha en f_inicio
            $('#f_final').datepicker('show');
        });

        // Inicializar el datepicker para el campo de fin
        $('#f_final').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true,
            startView: 1, // Comienza en la vista de días
            clearBtn: true // Añadir un botón para limpiar la selección
        }).on('show', function(e) {
            // Asegurarse de que el calendario de f_final permite el cambio de mes
            $(this).datepicker('setStartDate', null);
        });
    });

    $(document).ready(function() {
        // Asumimos que los periodos vienen ordenados de más antiguo a más reciente
        var options = $('#periodo_select option');
        var currentDate = new Date();
        var

            losest = null;
        var closestDifference = Infinity;

        options.each(function() {
            var optionDate = new Date($(this).data('fecha'));
            var difference = Math.abs(currentDate - optionDate);
            if (difference < closestDifference) {
                closestDifference = difference;
                closest = this;
            }
        });

        var closestIndex = $(closest).index();
        var visibleOptions = options.slice(Math.max(0, closestIndex - 1), closestIndex + 2);
        $('#periodo_select').empty().append(visibleOptions);
    });

</script>
