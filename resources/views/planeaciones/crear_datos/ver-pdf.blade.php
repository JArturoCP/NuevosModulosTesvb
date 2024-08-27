@if(session("verPDF"))
    @php $datos_mat=session()->get("datos_materia")@endphp
    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title " >Ver pdf</h4>
                    </div>
                    <div class="modal-body">
                        <section >
                                @includeif('partials.errors')
                                <div class="box box-info padding-1">
                                            <iframe src="/storage/{{$datos_mat[0]->enlace}}" width="470" height="500"></iframe>
                                </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
        </div>
    </div>
@endif
@push("scripts")

    <script type="text/javascript">
        $(document).ready(function (){
            $("#open_modal_edit").modal()
        })
    </script>
@endpush
