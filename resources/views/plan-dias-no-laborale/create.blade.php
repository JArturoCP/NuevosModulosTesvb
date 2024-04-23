<div class="modal fade" id="open_modal_laborale" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('plan-dias-no-laborale.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar dias no laborales </h4>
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
                                                    {{ Form::label('Selecciona día no laboral') }}
                                                    <input type="text" name="fecha" class="form-control datepicker {{$errors->has('fecha') ? 'is-invalid' : ''}}" placeholder="Selecciona día no laboral
                                                    {!! $errors->first('f_inicio', '<div class="invalid-feedback">:message</p>') !!}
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
    })
</script>
