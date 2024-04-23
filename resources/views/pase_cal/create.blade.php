<div class="modal fade" id="open_modal_calificacion" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('fecha_calificacion.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar fechas de pase de calificaciones</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            {{ Form::label('Selecciona Inicio de Pase de Calificaciones') }}
                                            <input type="date" name="f_inicio" class="form-control datepicker {{$errors->has('f_inicio') ? ' is-invalid' : ''}}" style="width: 300px;" placeholder="Inicio de Pase de Calificaciones">
                                            {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            {{ Form::label('Selecciona Fin de Pase de Calificaciones') }}
                                            <input type="date" name="f_final" class="form-control datepicker {{$errors->has('f_final') ? ' is-invalid' : ''}}" style="width: 300px;" placeholder="Fin de Pase de Calificaciones">
                                            {!! $errors->first('f_final', '<div class="invalid-feedback">:message</div>') !!}
                                        </div>
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            {{ Form::label('id_periodo', 'Periodo') }}
                                            <select name="id_periodo" class="form-control" style="width: 300px;">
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
    })
</script>
