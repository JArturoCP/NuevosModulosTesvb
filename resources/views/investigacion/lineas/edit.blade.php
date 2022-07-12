

    <div class="modal fade" id="modal_edit_lineas{{ $linea->id_linea}}" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST"  action="{{route('investigacion-linea.update',$linea->id_linea)}}" role="form" enctype="multipart/form-data">
        <input type="hidden" value="{{$linea->id_linea}}" name="id_linea">    

            <div class="modal-content">

            <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLongTitle">Editar Líneas</h5>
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
                                                       <input type="text" name="descripcion_l"  value="{{$linea->descripcion_l}}" class="form-control{{$errors->has('descripcion_l') ? ' is-invalid' : ''}}" placeholder="Escribe el texto*">
                                                       
                                                        <!-- @error('descripcion_l')<div class="alert alert-danger">{{$message}}</div>@enderror -->
                                                        @if($errors->has('descripcion_l')) {{--creacion de un span en caso de existir error--}}
                                                        @if (old("id_linea")==$linea->id_linea)
                                                        <span class="text-danger">{{ $errors->first('descripcion_l') }}</span>
                                                        @endif
                                                    @endif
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


