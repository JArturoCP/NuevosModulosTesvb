@if(session("VerPDFDocentes"))
    @php $datos_mat = session()->get("datos_materia_docente") @endphp
    <div class="modal fade" id="open_modal_verPDF" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Ver PDF</h4>
                </div>
                <div class="modal-body">
                    <section>
                        @includeif('partials.errors')
                        <div class="box box-info padding-1">
                            @if(isset($datos_mat[0]->enlace) && $datos_mat[0]->enlace)
                                <iframe src="/storage/{{$datos_mat[0]->enlace}}" width="470" height="500"></iframe>
                            @else
                                <p>No hay archivo PDF disponible para mostrar.</p>
                            @endif
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    @push("scripts")
        <script type="text/javascript">
            $(document).ready(function (){
                $("#open_modal_verPDF").modal('show'); // Muestra el modal al cargar la página
            });
        </script>
    @endpush
@endif
