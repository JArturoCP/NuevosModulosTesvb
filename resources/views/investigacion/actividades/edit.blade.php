     
     
    <div class="modal fade" id="modal-edit{{ $actividade->id_actividad}}" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST"  action="{{url('/actividades/'.$actividade->id_actividad)}}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Editar Actividades</h4>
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
                                                        {{ Form::label('Descripcion') }}
                                                        <input type="text" name="descripcion" value="{{ $actividade->descripcion}}" class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}" placeholder="descripcion">

                                                        {!! $errors->first('Descripcion', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group">    
                                                        {{ Form::label('Monto Solicitado') }}
                                                        <input type="text " name="monto_solicitado" value="{{ $actividade->monto_solicitado}}" class="form-control{{$errors->has('monto_solicitado') ? ' is-invalid' : ''}}" placeholder="Monto">

                                                        {!! $errors->first('Monto Solicitado', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group">   
                                                        {{ Form::label('id protocolo') }}
                                                        <input type="text " name="id_protocolo" value="{{ $actividade->id_protocolo}}" class="form-control{{$errors->has('id_protocolo') ? ' is-invalid' : ''}}" placeholder="id_protocolo">

                                                        {!! $errors->first('id protocolo', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group">      
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Fecha de Inicio') }}
                                                                <input type="date" name="f_inicial" value="{{ $actividade->f_inicial}}" class="form-control{{$errors->has('f_inicial') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha de Inicio', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Fecha Final') }}
                                                                <input type="date" name="f_final" value="{{ $actividade->f_final}}" class="form-control{{$errors->has('f_final') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            
                                                        </div>                                                  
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
