<div class="modal fade" id="modal-edit2{{$protocolo->id_protocolo}}" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST"  action="{{url('investigacion-g-protocolo.edit'.$protocolo->id_protocolo)}}" role="form" enctype="multipart/form-data">
            <input type="hidden" name="id_protocolo" value="{{$protocolo->id_protocolo}}" >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Editar Protocolo</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>        
                <div class="modal-body p-5">
                        <div class="row">
                                @includeif('partials.errors')
                                <div class="card card-default">
                                    <div class="card-body">
                                            <div class="box box-info padding-1">
                                                <div class="box-body">
                                                    <div class="form-group">
                                                        {{ csrf_field() }}
                                                        {{ method_field('PATCH') }}
                                                        <label for="titulo">Título del proyecto<small class="text-danger">*</small> </label>
                                                        <input type="text" name="titulo" value="{{$protocolo->titulo}}" class="form-control{{$errors->has('titulo') ? ' is-invalid' : ''}}" placeholder="Título*">
                                                        {!! $errors->first('Titulo', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>
                                                    <div class="form-group>
                                                        <label for="clave_registro">Clave de registro<small class="text-danger">*</small> </label>
                                                        <input type="text" name="clave_registro" value="{{$protocolo->clave_registro}}" class="form-control{{$errors->has('clave_registro') ? ' is-invalid' : ''}}" placeholder="Clave registro">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="resumen">Resumen<small class="text-danger">*</small> </label>
                                                        <input type="text" name="resumen" value="{{$protocolo->resumen}}" class="form-control{{$errors->has('resumen') ? ' is-invalid' : ''}}" placeholder="Resumen*">

                                                        {!! $errors->first('Resumen', '<div class="invalid-feedback">:message</p>') !!}
                                                    </div>

                                                    <div class="form-row mt-3">
                                                            <div class="col">
                                                                <label for="linea">Línea<small class="text-danger">*</small> </label>
                                                                <select class="form-control" name="id_linea" aria-label=".form-select-lg example">

                                                                    <option value="" selected disable>Selecciona un valor</option>
                                                                    @foreach($datosLineas as $lineas)
                                                                    <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                                                    @endforeach
                                                                </select>

                                                                {!! $errors->first('Linea', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                    </div>


                                                    <div class="form-row mt-3">
                                                            <div class="col-12">
                                                                <label for="date">Fecha de inicio<small class="text-danger">*</small> </label>
                                                                <input type="date" name="f_inicio" value="{{$protocolo->f_inicio}}" class="form-control{{$errors->has('f_inicio') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha de Inicio', '<div class="invalid-feedback">:message</p>') !!}
                                                            </div>
                                                            <div class="col">
                                                                <label for="date"> Fecha fin<small class="text-danger">*</small> </label>
                                                                <input type="date" name="f_final" value="{{$protocolo->f_fin}}" class="form-control{{$errors->has('f_final') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">

                                                                {!! $errors->first('Fecha Final', '<div class="invalid-feedback">:message</p>') !!}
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
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>
