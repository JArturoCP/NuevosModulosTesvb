

    <div class="modal fade" id="modal_prot" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('protocolos.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar Protocolo</h4>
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
                                                    <label for="titulo">titulo</label>
                                                    <input type="text" name="titulo" class="form-control{{$errors->has('titulo') ? ' is-invalid' : ''}}" placeholder="titulo">

                                                    @if ($errors->has('titulo'))
                                                        <span class="text-danger"> {{$errors->first('titulo')}}</span>
                                                    @endif
                                                    </div>

                                                    <div class="form-group">
                                                    <label for="resumen">Resumen</label>
                                                    <input type="text" name="resumen" class="form-control{{$errors->has('resumen') ? ' is-invalid' : ''}}" placeholder="resumen">

                                                    @if ($errors->has('resumen'))
                                                        <span class="text-danger"> {{$errors->first('resumen')}}</span>
                                                    @endif
                                                    </div>
                                                    <div class="form-group">

                                                    <div class="form-group">
                                                    <label for="clave_registro">Clave Registro</label>
                                                    <input type="text" name="clave_registro" class="form-control{{$errors->has('clave_registro') ? ' is-invalid' : ''}}" placeholder="clave_registro">

                                                    @if ($errors->has('clave_registro'))
                                                        <span class="text-danger"> {{$errors->first('clave_registro')}}</span>
                                                    @endif
                                                    </div>
                                                    <div class="form-group">
                                                    
                                                      
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Linea') }}
                                                                <select class="form-select" name="id_linea" aria-label="Default select example">
                                                                <option value="" selected disable>Selecciona un valor</option>
                                                                @foreach($datosLineas as $lineas)
                                                                <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                                                @endforeach
                                                                    </select>

                                                                {!! $errors->first('Linea', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Investigador') }}
                                                                <input type="text" name="id_investigador" class="form-control{{$errors->has('id_investigador') ? ' is-invalid' : ''}}" placeholder="id_investigador">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                        </div>
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Fecha de Inicio') }}
                                                                <input type="date" name="f_inicio" class="form-control{{$errors->has('f_inicio') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha de Inicio', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Fecha Final') }}
                                                                <input type="date" name="f_fin" class="form-control{{$errors->has('f_fin') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                        </div>
                                                       
                                                        <div class="col">
                                                            <label for="archivo_pdf">Selecciona el archivo en PDF</label>
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input"  name="archivo_pdf" >
                                                                <label class="custom-file-label" for="archivo_pdf">Selecciona el Archivo</label>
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

