<div class="modal fade" id="open_modal_vacaciones" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('dias_vacaciones.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar fechas de vacaciones</h4>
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
                                            {{ Form::label('Selecciona Inicio de Vacaciones') }}
                                            <input type="text" name="f_inicio" class="form-control datepicker {{$errors->has('f_inicio') ? 'is-invalid' : ''}}" placeholder="Selecciona Inicio de Vacaciones">
                                            {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('Selecciona Fin Vacaciones') }}
                                            <input type="text" name="f_final" class="form-control datepicker {{$errors->has('f_final') ? 'is-invalid' : ''}}" placeholder="Selecciona Fin Vacaciones">
                                            {!! $errors->first('f_final', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('id_periodo', 'Periodo') }}
                                            <select name="id_periodo" class="form-control">
                                                @foreach ($periodos as $periodo)
                                                    <option value="{{ $periodo->id_periodo }}">{{ $periodo->periodo }}</option>
                                                @endforeach
                                            </select>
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
        $('.datepicker').datepicker({
            format: 'yyyy/mm/dd',
            autoclose: true,
        });

        // Obtener la fecha actual
        var currentDate = new Date();


        $("select[name='id_periodo'] option").each(function() {
            var periodoStartDate = new Date($(this).data("start-date"));
            var periodoEndDate = new Date($(this).data("end-date"));


            if ((currentDate >= periodoStartDate && currentDate <= periodoEndDate) ||
                (currentDate < periodoStartDate && currentDate < periodoEndDate)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        $('input[name="f_final"]').change(function() {
            var fechaInicio = new Date($('input[name="f_inicio"]').val());
            var fechaFin = new Date($(this).val());


            if (fechaFin <= fechaInicio) {
                alert("La fecha de fin no puede ser menor que la fecha de inicio");
                $(this).val('');
            }
        });
    });
</script>

