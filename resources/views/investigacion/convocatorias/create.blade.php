
    <div class="modal fade" id="modal_convocatoria" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-general-convocatoria.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar Convocatoria</h4>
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
                                                        {{ Form::label('Convocatoria') }}
                                                        <input type="text" name="observaciones" class="form-control{{$errors->has('observaciones') ? ' is-invalid' : ''}}" placeholder="Convocatoria">

                                                        {!! $errors->first('Titulo', '<div class="invalid-feedback">:message</p>') !!}
                                                    
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Fecha de Inicio') }}
                                                                <input type="date" name="fecha_inicio" class="form-control{{$errors->has('fecha_inicio') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha de Inicio', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Fecha Final') }}
                                                                <input type="date" name="fecha_fin" class="form-control{{$errors->has('fecha_fin') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                        </div>
                                                       
                                                        <div class="col">
                                                            <label for="archivo_pdf">Selecciona el archivo en PDF</label>
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input"  name="archivo_pdf" >
                                                                <label class="custom-file-label" for="archivo_pdf">Selecciona un archivo</label>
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
