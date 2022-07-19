<div class="modal fade" id="modal_prot" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->        
        <form method="POST" action="{{ route('investigacion-g-protocolo.store') }}"  role="form" enctype="multipart/form-data">
            <input type="hidden" value="create" name="mode">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo protocolo</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>  
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            @includeif('partials.errors')
                            <label for="titulo">Título del proyecto<small class="text-danger">*</small> </label>
                            <input type="text" name="titulo" class="form-control{{$errors->has('titulo') ? ' is-invalid' : ''}}" placeholder="Título del proyecto">
                            @if ($errors->has('titulo'))
                                <span class="text-danger"> {{$errors->first('titulo')}}</span>
                            @endif
                        </div>
                        <div class="col-12">
                            @includeif('partials.errors')
                            <label for="clave_registro">Clave de registro<small class="text-danger">*</small> </label>
                            <input type="text" name="clave_registro" class="form-control{{$errors->has('clave_registro') ? ' is-invalid' : ''}}" placeholder="Clave registro">
                            @if ($errors->has('titulo'))
                                <span class="text-danger"> {{$errors->first('clave_registro')}}</span>
                            @endif
                        </div>
                        <div class="col-12">
                            <label for="resumen">Resumen<small class="text-danger">*</small> </label>
                            <textarea  type="text" name="resumen" class="form-control{{$errors->has('resumen') ? ' is-invalid' : ''}}" placeholder="Resumen" rows="3"></textarea>
                            @if ($errors->has('resumen'))
                                <span class="text-danger"> {{$errors->first('resumen')}}</span>
                            @endif
                        </div>
                        <div class="col-12">
                            <label for="date">Linea<small class="text-danger">*</small> </label>
                            <select class="form-control" name="id_linea" aria-label="Default select example">
                                <option value="" selected disable>Selecciona una línea</option>
                                @foreach($datosLineas as $lineas)
                                <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                @endforeach
                            </select>
                        </div>   
                        <div class="col-12">                               
                            <label for="date">Fecha de inicio<small class="text-danger">*</small> </label>
                            <input type="date" min="2022-09-01" max="2023-02-28" name="f_inicio" class="form-control{{$errors->has('f_inicio') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">
                            @if($errors->has('f_inicio')) {{--creacion de un span en caso de existir error--}}
                            <span class="text-danger">{{ $errors->first('f_inicio') }}</span>
                            @endif
                        </div>
                        <div class="col-12">                           
                            <label for="date"> Fecha fin<small class="text-danger">*</small> </label>
                            <input type="date" min="2022-09-01" max="2023-02-28" name="f_fin" class="form-control{{$errors->has('f_fin') ? ' is-invalid' : ''}}" placeholder="DD/MM/YYYY">
                            @if($errors->has('f_fin')) {{--creacion de un span en caso de existir error--}}
                            <span class="text-danger">{{ $errors->first('f_fin') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-white">
                <button type="submit" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>




