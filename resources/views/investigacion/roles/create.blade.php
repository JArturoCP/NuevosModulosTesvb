 <!-- Modal content//////// crear roles -->




<div class="modal rol" id="mod_rol" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-rol.store') }}"  role="form" enctype="multipart/form-data">
            <div class="modal-content">
               
            <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar  Rol</h4>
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
                                                        {{ Form::label('descripcion') }}
                                                        <input type="text" name="descripcion_r" class="form-control{{$errors->has('descripcion_r') ? ' is-invalid' : ''}}" placeholder="Descripcion">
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
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </div>
            </div>
        </form>
    </div>
</div>

 <!-- Modal content
//////////////////////
<form action="{{ url('/roles')}}" method="post" enctype="multipart/form-data">
 {{ csrf_field() }}
    
<label for="descripcion_r">Descripcion</label>
<textarea id="descripcion_r" name="descripcion_r" class="form-control"></textarea>

<input type="submit" value="Agregar">
               
</form>
-->