        <!--  MODAL AGREGAR  jovenes  -->
    <div class="modal fade" id="modal_add_protocolo" role="dialog">
    <div class="modal-dialog">
<!-- Modal content-->
        <form method="POST" action="{{ route('plan-productos.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar Producto Esperado</h4>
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
                                                        
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                <label for="titulo">Titulo</label>
                                                                <textarea id="titulo" name="titulo" class="form-control">
                                                                </textarea>
                                                            </div>

                                                            <div class="form-floating">
                                                                </select>
                                                                <label for="floatingSelect">Línea de Investigación</label>
                                                                <select class="form-select" id="floatingSelect" aria-label="Floating label select example">
                                                                    <option selected>Selecciona una línea de Investigacion</option>
                                                                    <option value="1">Sociedad y Cultura</option>
                                                                    <option value="2">Educacion</option>
                                                                    <option value="3">Filosofía</option>
                                                            </div>
                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                    <label for="resumen">Resumen</label>
                                                                    <textarea id="resumen" name="resumen" class="form-control">
                                                                    </textarea>
                                                            </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-row mt-3">
                                                            <div class="col">
                                                                <label for="f_inicio">Fecha de inicio</label>
                                                                <input type="date" class="form-control" name="f_inicio" placeholder="Fecha de inicio">
                                                            </div>
                                                            <div class="col">
                                                                <label for="f_final">Fecha de termino</label>
                                                                <input type="date" class="form-control" name="f_final" placeholder="Fecha de Termino">
                                                            </div>


                                                            <div class="col">
                                                                <label for="f_final">Selecciona el protocolo en archivo PDF</label>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" id="archivo_pdf" name="archivo_pdf" >
                                                                    <label class="custom-file-label" for="archivo_pdf">Selecciona un archivo</label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-row mx-3 d-md-block ">
                                                            <input type="submit" class="btn btn-success" value="Guardar">
                                                        </div>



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
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </div>
            </div>
        </form>
    </div>
</div>
