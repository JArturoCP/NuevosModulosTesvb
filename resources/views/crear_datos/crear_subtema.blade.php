@if(session("showSubtemas"))
@php $unidad1=session()->get("unidad")@endphp
<div class="modal fade" id="open_modal_edit" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('plan-subtemas.store') }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar subtema</h4>
                </div>
                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                @csrf
                                <div class="box box-info padding-1">
                                    <div class="box-body">
                                        <div class="form-group">
                                            {{ Form::label('Unidad') }}
                                            <div>
                                                <h4>
                                                    {{$unidad1->nombre}}
                                                </h4>
                                            </div>
                                            <input type="text" class="form-control{{$errors->has('id_unidad') ? ' is-invalid' : ''}}"
                                            " name="id_unidad" hidden value="{{$unidad1->id_unidad}}">
                                            {!! $errors->first('id_unidad', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                        <div class="form-group">
                                            {{ Form::label('Subtema') }}
                                            <input type="text" name="descripcion"
                                                   class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}"
                                                   placeholder="Subtema">
                                            {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</p>') !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"
                    >Enviar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                    data-toggle="collapse"
                    data-target="#collapse{{$unidad1->id_unidad}}" aria-expanded="true"
                    aria-controls="collapseOne"
                    >Cerrar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
