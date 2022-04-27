        <!--  MODAL AGREGAR  jovenes  -->
        <div class="modal fade" id="modal_aspectos" role="dialog">
    <div class="modal-dialog">
<!-- Modal content-->
        <form method="POST" action="{{ route('aspectos.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
                <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Agregar Aspectos</h4>
                </div>

                    <div class="modal-body">
                        <section class="content container-fluid">
                            <div class="row">
                                <div class="col-md-13">
                                    @includeif('partials.errors')
                                    <div class="card card-default">
                                        <div class="card-body">
                                                @csrf
                                                <div class="box box-info padding-1">
                                                    <div class="box-body">
                                                        <div class="form-group">
                                                    <!--        {{ Form::label('descripcion') }}
                                                        <input type="text" name="descripcion" class="form-control{{$errors->has('descripcion') ? ' is-invalid' : ''}}" placeholder="Descripcion">
                                                              -->   
                                                            <label for="descripcion_a">Descripcion</label>
                                                            <input type="text" name="descripcion_a" class="form-control{{$errors->has('descripcion_a') ? ' is-invalid' : ''}}" placeholder="Descripcion">
                                                            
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
