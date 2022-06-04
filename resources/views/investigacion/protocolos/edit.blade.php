<div class="modal fade" id="modal-edit2{{$protocolo->id_protocolo}}" role="dialog">
    <div class="modal-dialog">


        <!-- Modal content-->
        <form method="POST"  action="{{url('/protocolos/'.$protocolo->id_protocolo)}}" role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
                <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Editar Protocolo</h4>
                </div>
                <input type="hidden" name="id_protocolo" value="{{$protocolo->id_protocolo}}" >
    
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
                                                    </div>

                                                    <div class="form-group">    
                                                        {{ Form::label('Resumen') }}
                                                        <input type="text" name="resumen" value="{{$protocolo->resumen}}" class="form-control{{$errors->has('resumen') ? ' is-invalid' : ''}}" placeholder="Resumen">
         
                                                        {!! $errors->first('Resumen', '<div class="invalid-feedback">:message</p>') !!} 
                                                    </div>

                                                    <div class="form-row mt-3">
                                                            <div class="col">
                                                                {{ Form::label('Linea') }}
                                                                <select class="form-select form-select-lg mb-3" name="id_linea" aria-label=".form-select-lg example">
                                                                
                                                                    <option value="" selected disable>Selecciona un valor</option>
                                                                    @foreach($datosLineas as $lineas)
                                                                    <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                                                    @endforeach
                                                                </select>

                                                                {!! $errors->first('Linea', '<div class="invalid-feedback">:message</p>') !!}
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
                                                        
                                                    <div class="form-group"> 
                                                         <div class="col">
                                                            {{ Form::label('Archivo PDF') }}

                                                            <input type="file" name="archivo_pdf"  class="form-control{{$errors->has('archivo_pdf') ? ' is-invalid' : ''}}" placeholder="archivo_pdf">
                                                                
                                                            {!! $errors->first('Archivo PDF', '<div class="invalid-feedback">:message</p>') !!}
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
