@if(session("cargarPDFDocentes"))
    @php $datos_mat = session()->get("datos_materia_docente") @endphp
    <div class="modal fade" id="open_modal_cargaPDF" role="dialog">
        <div class="modal-dialog">
            <form method="POST"
                  action="{{ route('guardarPDFDocentes', $datos_mat[0]->id_materia) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Cargar PDF</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="col-md-12">
                                @includeif('partials.errors') <!-- Incluye la vista de errores si existe -->
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <input type="hidden" name="id_temario"
                                                   value="{{$datos_mat[0]->id_temario}}" readonly>

                                            <label for="enlace">Seleccionar archivo PDF:</label>
                                            <input accept="application/pdf" type="file" name="enlace"
                                                   class="form-control{{$errors->has('enlace') ? ' is-invalid' : ''}}">
                                            {!! $errors->first('enlace', '<div class="invalid-feedback">:message</div>') !!}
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
                $("#open_modal_cargaPDF").modal('show'); // Muestra el modal al cargar la página
            });
        </script>
    @endpush
@endif
