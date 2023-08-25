
@if(session("editVacaciones"))
    @php $planDiasVacaciones=session()->get("editVacaciones") @endphp

    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <form method="POST"
                  action="{{ route('dias_vacaciones.update', $planDiasVacaciones->id_vacaciones) }}"
                  role="form" enctype="multipart/form-data">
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
                                                    <input type="date" class="datepicker" name="fecha_inicio" class="form-control{{$errors->has('fecha_inicio') ? ' is-invalid' : ''}}"
                                                           placeholder="fecha_inicio" value="{{ $planDiasVacaciones->f_inicio }}">
                                                    {!! $errors->first('fecha_inicio', '<div class="invalid-feedback">:message</div>') !!}
                                                </div>

                                                <div class="form-group">
                                                    {{ Form::label('Fin de vacaciones') }}
                                                    <input type="date" class="datepicker" name="fecha_final" class="form-control{{$errors->has('fecha_final') ? ' is-invalid' : ''}}"
                                                           placeholder="fecha_final" value="{{ $planDiasVacaciones->f_final }}">
                                                    {!! $errors->first('fecha_final', '<div class="invalid-feedback">:message</div>') !!}
                                                </div>

                                                <div class="form-group">
                                                    {{ Form::label('id_periodo', 'Periodo') }}
                                                    <select name="id_periodo" class="form-control">
                                                        @foreach ($periodos as $periodo)
                                                            <option value="{{ $periodo->id_periodo }}" {{ $planDiasVacaciones->id_periodo == $periodo->id_periodo ? 'selected' : '' }}>
                                                                {{ $periodo->periodo }}
                                                            </option>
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

@endif
