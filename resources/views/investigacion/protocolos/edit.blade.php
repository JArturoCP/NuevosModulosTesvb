<div class="modal fade" id="modal-edit2" role="dialog">
    <div class="modal-dialog">
      
        <!-- Modal content-->
        <form method="POST"  action="{{url('/protocolos/'.$protocolo->id_protocolo)}}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Editar Protocolo</h4>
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
                                                        {{ Form::label('Titulo') }}
                                                        <input type="text" name="titulo" value="{{$protocolo->titulo}}" class="form-control{{$errors->has('titulo') ? ' is-invalid' : ''}}" placeholder="Titulo">

                                                        {!! $errors->first('Titulo', '<div class="invalid-feedback">:message</p>') !!}
                                                        
                                                        {{ Form::label('Resumen') }}
                                                        <input type="text" name="resumen" value="{{$protocolo->resumen}}" class="form-control{{$errors->has('resumen') ? ' is-invalid' : ''}}" placeholder="Resumen">

                                                        {!! $errors->first('Resumen', '<div class="invalid-feedback">:message</p>') !!} 

                                                        {{ Form::label('Clave de Registro') }}
                                                        <input type="text" name="clave_registro" value="{{$protocolo->clave_registro}}" class="form-control{{$errors->has('clave_registro') ? ' is-invalid' : ''}}" placeholder="Clave de Registro">

                                                        {!! $errors->first('Resumen', '<div class="invalid-feedback">:message</p>') !!} 
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Linea') }}
                                                                <input type="text" name="id_linea" value="{{$protocolo->id_linea}}" class="form-control{{$errors->has('id_linea') ? ' is-invalid' : ''}}" placeholder="id_linea">

                                                                {!! $errors->first('Linea', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Investigador') }}
                                                                <input type="text" name="id_investigador" value="{{$protocolo->id_investigador}}" class="form-control{{$errors->has('id_investigador') ? ' is-invalid' : ''}}" placeholder="id_investigador">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                        </div>
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Fecha de Inicio') }}
                                                                <input type="date" name="f_inicio" value="{{$protocolo->f_inicio}}" class="form-control{{$errors->has('f_inicio') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha de Inicio', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            <div class="col">
                                                                {{ Form::label('Fecha Final') }}
                                                                <input type="date" name="f_fin" value="{{$protocolo->f_fin}}" class="form-control{{$errors->has('f_fin') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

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
@section("scripts")
<script type="text/javascript">
   new bootstrap.Modal(document.getElementById('modal-edit2')).show();///mandar llamar el modal de editar
</script>
@endsection