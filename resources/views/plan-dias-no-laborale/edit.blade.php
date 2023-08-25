
@if(session("editLaborales"))
    @php $planDiasNoLaborale=session()->get("editLaborales") @endphp

    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <form method="POST"
                  action="{{ route('plan-dias-no-laborale.update', $planDiasNoLaborale->id_fecha) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar fecha de dia no laboral</h4>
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
                                                        {{ Form::label('Dia no laboral') }}
                                                        <input type="date" class="datepicker" name="fecha" class="form-control{{$errors->has('fecha') ? ' is-invalid' : ''}}"
                                                               placeholder="fecha" value="{{$planDiasNoLaborale->fecha}}">

                                                        {!! $errors->first('fecha', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group">
                                                        {{ Form::label('id_periodo', 'Periodo') }}
                                                        <select name="id_periodo" class="form-control">
                                                            @foreach ($periodos as $periodo)
                                                                <option value="{{ $periodo->id_periodo }}" {{ $planDiasNoLaborale->id_periodo == $periodo->id_periodo ? 'selected' : '' }}>
                                                                    {{ $periodo->periodo }}
                                                                </option>
                                                            @endforeach
                                                        </select>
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

@endif
