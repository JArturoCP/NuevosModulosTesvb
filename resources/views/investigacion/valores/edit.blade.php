     
     
    <div class="modal fade" id="modal-edit{{ $valore->id_valor}}" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST"  action="{{url('/valores/'.$valore->id_valor) }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Editar valor</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                </div>
                <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <form action="">
                    <div class="row">
                        <div class="col-12">
                                @includeif('partials.errors')
                                <div class="card card-default">
                                    <div class="card-body">
                                            
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                    {{ csrf_field() }}
                                                        {{ method_field('PATCH') }}
                                                        {{ Form::label('descripcion') }}
                                                    
                                                        <input type="text" name="descripcion_v" value="{{$valore->descripcion_v}}" class="form-control{{$errors->has('descripcion_v') ? ' is-invalid' : ''}}" placeholder="Descripcion">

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
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>
