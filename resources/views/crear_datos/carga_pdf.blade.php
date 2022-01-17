@if(session("showTemarios"))
    @php $datos_mat=session()->get("datos_materia")@endphp
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog">
            <form method="POST"
                  action="{{ route('plan-temarios.update', $datos_mat[0]->id_materia) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Cargar pdf</h4>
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
                                            <input rows="15" accept="image/jpeg,image/png/pdf/docx" multiple type="file"
                                                   name="enlace"
                                                   class="form-control{{$errors->has('enlace') ? ' is-invalid' : ''}}"
                                                   placeholder="enlace"
                                                   value="{{$datos_mat[0]->enlace}}">{{$datos_mat[0]->enlace}}</input>
                                            {!! $errors->first('enlace', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                    </div>
                                    <div class="alert alert-danger" role="alert">
                                        Cargar el archivo en el formato correcto, ya que solo carga archivos img, jpg,
                                        jpeg y png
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
