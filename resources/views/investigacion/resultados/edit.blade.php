<div class="modal fade" id="modal_resultados" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
     
        <form method="POST"  action="{{route('resultados.update',$resultado->id_resultados) }}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
       
            <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLongTitle">Editar resultado</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                </div>

                <div class="modal-body">
                    <section class="content container-fluid">
                        <div class="row">
                            <div class="col-md-13">
                                @includeif('partials.errors')
                                <div class="card card-default">
                                    <div class="card-body">
                                            
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                    {{ csrf_field() }}
                                                        {{ method_field('PATCH') }}
                                                        {{ Form::label('descripcion') }}
                                                    
                                                        <input type="text" name="descripcion_r" value="{{$resultado->descripcion_r}}" class="form-control{{$errors->has('descripcion_r') ? ' is-invalid' : ''}}" placeholder="Escribe el texto*">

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

      