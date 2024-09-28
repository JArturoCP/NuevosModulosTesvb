
@if(session("editSubtema"))

    @php $planSubtema=session()->get("subtema") @endphp
    <div class="modal fade" id="open_modal_edit" role="dialog">
        <div class="modal-dialog">
            <form method="POST"
                  action="{{ route('plan-subtemas.update', $planSubtema->id_subtema) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar subtema</h4>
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
                                                <input type="text" name="descripcion"
                                                       class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                       placeholder="descripcion"
                                                       value="{{$planSubtema->descripcion}}">
                                                {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                                data-toggle="collapse"
                                data-target="#collapse{{$planSubtema->id_unidad}}" aria-expanded="true"
                                aria-controls="collapseOne"
                        >Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @push("scripts")
        <script type="text/javascript">
            $(document).ready(function (){

                $("#open_modal_edit").modal('show');

            });
        </script>
    @endpush
@endif
