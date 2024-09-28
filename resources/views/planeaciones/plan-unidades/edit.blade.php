@if(session("editUnidad"))
    @php
        $planUnidade=session()->get("dataUnidad");
        $show_modal = session()->get("show_modal", false);
    @endphp
    <div class="modal fade" id="open_modal_edit_unidad" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <form method="POST"
                  action="{{ route('plan-unidades.update', $planUnidade->id_unidad) }}"
                  role="form" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Modificar unidad</h4>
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
                                            {{ Form::label('numero') }}
                                            <input type="text" name="numero"
                                                   class="form-control{{$errors->has('numero') ? ' is-invalid' : ''}}"
                                                   placeholder="numero" value="{{$planUnidade->numero}}">
                                            {!! $errors->first('numero', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('nombre') }}
                                            <input type="text" name="nombre"
                                                   class="form-control{{$errors->has('nombre') ? ' is-invalid' : ''}}"
                                                   placeholder="nombre" value="{{$planUnidade->nombre}}">
                                            {!! $errors->first('nombre', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                        <div class="form-group" hidden="">
                                            {{ Form::label('id_temarios') }}
                                            <input type="text" name="id_temarios" hidden=""
                                                   class="form-control{{$errors->has('id_temarios') ? ' is-invalid' : ''}}"
                                                   placeholder="id_temarios" value="{{$planUnidade->id_temario}}"
                                                   disabled>
                                            {!! $errors->first('id_temarios', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('competencia') }}
                                            <input type="text" name="competencia"
                                                   class="form-control{{$errors->has('competencia') ? ' is-invalid' : ''}}"
                                                   placeholder="competencia" value="{{$planUnidade->competencia}}">
                                            {!! $errors->first('competencia', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" >Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @push("scripts")

        <script type="text/javascript">
            $(document).ready(function () {
                $("#open_modal_edit_unidad").modal('show');
            })
        </script>
    @endpush
@endif
