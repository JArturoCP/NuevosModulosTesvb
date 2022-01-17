@if(session("edit"))
    @php $planTemario=session()->get("edit") @endphp
    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <form method="POST"
                  action="{{ route('plan-temarios.update', $planTemario->id_temario) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar Temario</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                @method('PATCH')
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            {{ Form::label('Competencia a Desarrollar') }}
                                            <textarea rows="15" type="text" name="competencia_d"
                                                      class="form-control{{$errors->has('competencia_d') ? ' is-invalid' : ''}}"
                                                      placeholder="Fuentes"
                                                      value="{{$planTemario->competencia_d}}">{{$planTemario->competencia_d}}</textarea>
                                            {!! $errors->first('competencia_d', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Enviar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
