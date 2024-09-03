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
    $(document).ready(function (){
        // Inicializar el datepicker para el campo de fecha
        $('.datepicker').datepicker({
            format: 'yyyy/mm/dd', // Formato de la fecha
            autoclose: true,       // Cierra el datepicker automáticamente después de seleccionar una fecha
            todayHighlight: true   // Resalta el día actual
        });

        // Seleccionar el período actual, el anterior y el siguiente basado en la fecha actual del dispositivo
        var options = $('select[name="id_periodo"] option');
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
            $('select[name="id_periodo"]').empty().append(visibleOptions);
            $(closest).prop('selected', true);
        }
    });
</script>

