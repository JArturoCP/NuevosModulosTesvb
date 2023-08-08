@if(session("edit"))
    @php $planEstrategia=session()->get("edit") @endphp
    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <form method="POST"
                  action="{{ route('plan-estrategias.update', $planEstrategia->id_estrategia) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar estrategias</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="">
                                <div class="col-md-13">
                                    @includeif('partials.errors')
                                    <div class="card card-default">
                                        <div class="card-header">
                                            <span class="card-title">Actualizar Estrategias</span>
                                        </div>
                                        <div class="card-body">
                                            @method('PATCH')
                                            @csrf
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        {{ Form::label('id_tema_sesion') }}
                                                        <input type="text" name="id_tema_sesion"
                                                               class="form-control{{$errors->has('id_tema_sesion') ? ' is-invalid' : ''}}"
                                                               placeholder="id_tema_sesion"
                                                               value="{{$planEstrategia->id_tema_sesion}}">
                                                        {!! $errors->first('id_tema_sesion', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group">
                                                        {{ Form::label('estrategias') }}
                                                        <input type="text" name="estrategias"
                                                               class="form-control{{$errors->has('estrategias') ? ' is-invalid' : ''}}"
                                                               placeholder="estrategias"
                                                               value="{{$planEstrategia->estrategias}}">
                                                        {!! $errors->first('estrategias', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                </div>
                                            </div>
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
