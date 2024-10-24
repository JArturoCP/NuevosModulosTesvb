@if(session("cargaPDF"))
    @php $datos_mat = session()->get("datos_materia") @endphp
    <div class="modal fade" id="open_modal_cargaPDF" role="dialog">
        <div class="modal-dialog">
            <form id="form_cargar_pdf" method="POST"
                  action="{{ route('guardarPDF', $datos_mat[0]->id_materia) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Cargar PDF</h4>
                    </div>
                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="col-md-12">
                                @includeif('partials.errors')
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <input type="text" name="id_temario" hidden
                                                   class="form-control{{ $errors->has('id_temario') ? ' is-invalid' : '' }}"
                                                   placeholder="id_temario"
                                                   value="{{ $datos_mat[0]->id_temario }}" readonly>

                                            <input accept=".pdf" type="file"
                                                   name="enlace" id="file_input"
                                                   class="form-control{{ $errors->has('enlace') ? ' is-invalid' : '' }}"
                                                   placeholder="enlace"
                                                   value="{{ $datos_mat[0]->enlace }}">
                                            {{ $datos_mat[0]->enlace }}

                                            {!! $errors->first('enlace', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="submit_button" class="btn btn-primary">Enviar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push("scripts")
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

        <!-- Estilos personalizados para centrar el toast -->
        <style>
            .toast-center {
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                position: fixed;
            }
        </style>

        <script type="text/javascript">
            $(document).ready(function () {
                // Mostrar modal cuando la página carga
                $("#open_modal_cargaPDF").modal();

                // Evento submit del formulario
                $('#form_cargar_pdf').on('submit', function (e) {
                    var fileInput = document.getElementById('file_input');
                    var file = fileInput.files[0];

                    if (file && file.size > 5 * 1024 * 1024) { // 5MB en bytes
                        e.preventDefault();

                        // Deshabilitar el botón de enviar
                        $("#submit_button").prop("disabled", true);

                        // Mostrar un mensaje de error utilizando Toastr en el centro de la pantalla
                        toastr.error("El archivo excede el límite de 5MB. Seleccione un archivo más pequeño.", "Error de archivo", {
                            closeButton: true,
                            progressBar: true,
                            timeOut: 5000,
                            positionClass: "toast-center" // Clase personalizada
                        });
                    } else {
                        // Habilitar el botón de enviar si el archivo es válido
                        $("#submit_button").prop("disabled", false);
                    }
                });

                // Evento de cambio del input file para mostrar el toast cuando se selecciona el archivo
                $('#file_input').on('change', function () {
                    var file = this.files[0];
                    if (file && file.size <= 5 * 1024 * 1024) {
                        // Mostrar toast de éxito cuando se selecciona un archivo válido
                        toastr.success("Archivo cargado correctamente. Puedes enviar el formulario.", "Archivo válido", {
                            closeButton: true,
                            progressBar: true,
                            timeOut: 5000,
                            positionClass: "toast-center" // Clase personalizada
                        });

                        // Habilitar el botón de enviar
                        $("#submit_button").prop("disabled", false);
                    }
                });
            });
        </script>
    @endpush
@endif
