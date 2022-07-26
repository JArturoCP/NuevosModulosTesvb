<div class="modal fade" id="modal-protocolo" role="dialog">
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
                        <div class="col-12 mt-2 mt-2">
                            <label for="titulo">Título del proyecto<small class="text-danger">*</small> </label>
                            <input type="text" name="titulo" class="form-control" placeholder="Título del proyecto" value="{{old('titulo') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('titulo') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-2">                               
                            <label for="date">Fecha de inicio<small class="text-danger">*</small> </label>
                            <input type="date" min="2022-09-01" max="2023-02-28" name="f_inicio" class="form-control" placeholder="DD/MM/YYYY" value="{{old('f_inicio') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('f_inicio') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-2">                           
                            <label for="date"> Fecha fin<small class="text-danger">*</small> </label>
                            <input type="date" min="2022-09-01" max="2023-02-28" name="f_fin" class="form-control" placeholder="DD/MM/YYYY" value="{{old('f_fin') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('f_fin') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif                         
                        </div>
                        <div class="col-12 mt-2">
                            <label for="date">Linea<small class="text-danger">*</small> </label>
                            <select class="form-control" name="id_linea" aria-label="Default select example" value="{{old('linea') ?? ''}}">
                                <option value="" selected disable>Selecciona una línea</option>
                                @foreach($datosLineas as $lineas)
                                    <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                @endforeach
                            </select>
                            @if(old("mode")=='create')
                                @error('id_linea') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div> 
                        <div class="col-12 mt-2">
                            <label for="clave_registro">Clave de registro<small class="text-danger">*</small> </label>
                            <input type="text" name="clave_registro" class="form-control" placeholder="Clave registro" value="{{old('clave_registro') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('clave_registro') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div>
                        <div class="col-12 mt-2">
                            <label for="resumen">Resumen<small class="text-danger">*</small> </label>
                            <textarea  type="text" name="resumen" class="form-control" placeholder="Resumen" rows="3" value="{{old('resumen') ?? ''}}"></textarea>
                            @if(old("mode")=='create')
                                @error('resumen') <span class="text-danger">{{ $message }}</span> @enderror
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




