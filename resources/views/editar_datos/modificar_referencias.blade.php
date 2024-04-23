
@if(session()->has("showReferencias"))

    @php $datos_mat=session()->get("datos_materia")@endphp
    <div  class="modal fade" tabindex="-1" aria-hidden="true" id="open_modal_ref" role="dialog">
        <div class="modal-dialog">
            <form method="POST"
                  action="{{ route('plan-temarios.update', $datos_mat[0]->id_temario) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar referencias</h4>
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
                                            <textarea rows="15" type="text" name="fuentes_i"
                                                      class="form-control{{$errors->has('fuentes_i') ? ' is-invalid' : ''}}"
                                                      placeholder="Fuentes de informacion"
                                                      value="{{$datos_mat[0]->fuentes_i}}">{{$datos_mat[0]->fuentes_i}}</textarea>
                                            {!! $errors->first('fuentes_i', '<div class="invalid-feedback">:message</p>') !!}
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

    @push("scripts")

        <script type="text/javascript">
            $(document).ready(function (){
                $("#open_modal_ref").modal()
            })
        </script>
    @endpush
@endif
