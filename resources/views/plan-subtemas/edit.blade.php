
@if(session("edit"))
    @php $planSubtema=session()->get("edit") @endphp

<div class="modal fade" id="open_modal_edit" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST"
              action="{{ route('plan-subtemas.update', $planSubtema->id_subtemas) }}"
              role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Modificar Subtema</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                <div class="card card-default">
                                    <div class="card-header">
                                        <span class="card-title">Editar Estrategias</span>
                                    </div>
                                    <div class="card-body">
                                            @method('PATCH')
                                            @csrf
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                <div class="form-group">
                                                    {{ Form::label('id_unidad') }}
                                                    <input type="text" name="id_unidad"class="form-control{{$errors->has('id_unidad') ? ' is-invalid' : ''}}"
                                                               placeholder="id_unidad" value="{{$planSubtema->id_unidad}}">
                                                    {!! $errors->first('id_unidad', '<div class="invalid-feedback">:message</p>') !!}
                                                </div>

                                                <div class="form-group">
                                                    {{ Form::label('descripcion') }}
                                                   <input type="text" name="descripcion" class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                               placeholder="descripcion" value="{{$planSubtema->descripcion}}">
                                                    {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
                                                </div>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                    <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </div>
            </div>
        </form>

    </div>
</div>

    @endif
