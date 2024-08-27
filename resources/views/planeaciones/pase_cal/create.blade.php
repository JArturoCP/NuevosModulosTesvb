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
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            {{ Form::label('Selecciona Inicio de Pase de Calificacion') }}
                                            <input type="text" id="f_inicio" name="f_inicio" class="form-control datepicker {{$errors->has('f_inicio') ? 'is-invalid' : ''}}" placeholder="Selecciona Inicio de Pase de Calificacion">
                                            {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('Selecciona fin de Pase de Calificacion') }}
                                            <input type="text" id="f_final" name="f_final" class="form-control datepicker {{$errors->has('f_final') ? 'is-invalid' : ''}}" placeholder="Selecciona fin de Pase de Calificacion">
                                            {!! $errors->first('f_final', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('id_periodo', 'Periodo') }}
                                            <select name="id_periodo" class="form-control">
                                                @foreach ($periodos as $periodo)
                                                    <option value="{{ $periodo->id_periodo }}">{{ $periodo->periodo }}</option>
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
        $('.datepicker').datepicker({
            format: 'yyyy/mm/dd',
            autoclose: true,
        });

        // Set the date in 'Selecciona Fin Vacaciones' when the datepicker is shown
        $('#f_final').on('show', function(e) {
            var inicioVal = $('#f_inicio').val();
            if (inicioVal) {
                $('#f_final').datepicker('update', inicioVal);
            }
        });
    });
</script>
