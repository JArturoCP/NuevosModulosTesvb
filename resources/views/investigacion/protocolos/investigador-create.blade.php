<div class="modal fade" id="modal-investigador" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->        
        <form method="POST" action="{{ route('investigacion-g-protocolo.investigadores', $protocolo->id_protocolo) }}"  role="form" enctype="multipart/form-data">
            <!-- pasar el parametro del id protocolo -->
            <input type="hidden" value="create investigador" name="mode">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar nuevo investigador</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>  
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12 mt-2">
                            <label>Investigador<small class="text-danger">*</small></label>
                            <select class="form-control" name="id_investigador" aria-label="Default select example" value="{{old('id_usuario') ?? ''}}">
                                <option value="" selected disable>Seleccione un investigador</option>
                                @foreach($investigadores as $investigador)
                                    <option value="{{$investigador->id_investigador}}">{{$investigador->user->informacionPersonal->nombre ?? 'sin registro'}}</option>
                                @endforeach
                            </select>
                            @if(old("mode")=='create investigador')
                                @error('id_investigador') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div>
                        <div class="col-12 mt-2">
                            <label>Rol<small class="text-danger">*</small> </label>
                            <select class="form-control" name="id_rol" aria-label="Default select example" value="{{old('id_rol') ?? ''}}">
                                <option value="" selected disable>Seleccione un rol</option>
                                @foreach($roles as $rol)
                                    <option value="{{$rol->id_rol}}">{{$rol->descripcion_r}}</option>
                                @endforeach
                            </select>
                            @if(old("mode")=='create investigador')
                                @error('id_rol') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div>
                        <!-- <div class="col-12 mt-2">
                            <label>Docente <small class="text-danger">*</small></label>
                            <select class="form-control" name="id_usuario" aria-label="Default select example" value="{{old('id_usuario') ?? ''}}">
                                <option value="" selected disable>Selecciona una línea</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{$usuario->id_usuario}}">{{$usuario->informacionPersonal->nombre ?? 'sin registro'}}</option>
                                @endforeach
                            </select>
                            @if(old("mode")=='create investigador')
                                @error('id_usuario') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div>
                        <div class="col-12 mt-2">
                            <label>Rol<small class="text-danger">*</small> </label>
                            <select class="form-control" name="id_rol" aria-label="Default select example" value="{{old('id_rol') ?? ''}}">
                                <option value="" selected disable>Selecciona una línea</option>
                                @foreach($roles as $rol)
                                    <option value="{{$rol->id_rol}}">{{$rol->descripcion_r}}</option>
                                @endforeach
                            </select>
                            @if(old("mode")=='create investigador')
                                @error('id_rol') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div>  -->
                        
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




