@if(session("cargaPDF"))
    @php $datos_mat=session()->get("datos_materia")@endphp
    <div class="modal fade" id="open_modal_cargaPDF" role="dialog">
        <div class="modal-dialog">
            <form method="POST"
                  action="{{ route('guardarPDF', $datos_mat[0]->id_materia) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Cargar pdf</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                @method('POST')
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <input type="text" name="id_temario" hidden
                                               class="form-control{{$errors->has('id_temario') ? ' is-invalid' : ''}}"
                                               placeholder="id_temario"
                                               value="{{$datos_mat[0]->id_temario}}" readonly>

                                            <input rows="15" accept="application/pdf" multiple type="file"
                                               name="enlace"
                                               class="form-control{{$errors->has('enlace') ? ' is-invalid' : ''}}"
                                               placeholder="enlace"
                                               value="{{$datos_mat[0]->enlace}}">{{$datos_mat[0]->enlace}}
                                            </input>
                                            {!! $errors->first('enlace', '<div class="invalid-feedback">:message</p>') !!}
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
    @push("scripts")

        <script type="text/javascript">
            $(document).ready(function (){
                $("#open_modal_cargaPDF").modal()
            })
        </script>
    @endpush
@endif
