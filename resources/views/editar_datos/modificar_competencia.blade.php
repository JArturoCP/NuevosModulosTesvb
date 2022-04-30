@if(session("showTemarios"))
    @php $datos_mat=session()->get("datos_materia")@endphp
    <div class="modal fade" id="modificar_competencia" role="dialog">
        <div class="modal-dialog">
            <form method="POST"
                  action="{{ route('plan-temarios.update', $datos_mat[0]->id_temario) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar Competencia</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div>
                                <div class="col-md-12">
                                    @includeif('partials.errors')
                                    @method('PATCH')
                                    @csrf
                                    <div class="box box-info padding-1">
                                        <div class="box-body">
                                            <div class="form-group">
                                                <textarea rows="15" type="text" name="competencia_d"
                                                          class="form-control{{$errors->has('competencia_d') ? ' is-invalid' : ''}}"
                                                          placeholder="competencia_d"
                                                          value="{{$datos_mat[0]->competencia_d}}">{{$datos_mat[0]->competencia_d}}</textarea>
                                                {!! $errors->first('competencia_d', '<div class="invalid-feedback">:message</p>') !!}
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
