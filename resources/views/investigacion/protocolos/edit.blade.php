<div class="modal fade" id="modal-edit-{{$protocolo->id_protocolo}}" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST"  action="{{route('investigacion-g-protocolo.update',$protocolo->id_protocolo)}}" role="form" enctype="multipart/form-data">

            {{ csrf_field() }}
            {{ method_field('PATCH') }}

            <input type="hidden" name="id_protocolo" value="{{$protocolo->id_protocolo}}" >

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar Protocolo</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>        
                </div>        
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="titulo">Título del proyecto<small class="text-danger">*</small> </label>
                            <input type="text" name="titulo" value="{{old('id_protocolo') ?? $protocolo->titulo}}" class="form-control" placeholder="Título*">
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('titulo') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-2">
                            <label for="date">Fecha de inicio<small class="text-danger">*</small> </label>
                            <input type="date" name="f_inicio" value="{{old('id_protocolo') ??$protocolo->f_inicio}}" class="form-control" placeholder="DD/MM/YYYY">
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('f_inicio') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif                            
                        </div>
                        <div class="col-6 mt-2">
                            <label for="date"> Fecha fin<small class="text-danger">*</small> </label>
                            <input type="date" name="f_fin" value="{{old('id_protocolo') ??$protocolo->f_fin}}" class="form-control" placeholder="DD/MM/YYYY">
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('f_fin') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div>
                        <div class="col-12 mt-2">
                            <label for="linea">Línea<small class="text-danger">*</small> </label>
                            <select class="form-control" name="id_linea" aria-label=".form-select-lg example">
                                <option value="{{old('id_protocolo') ??$protocolo->id_linea}}" selected disable>{{$protocolo->linea->descripcion_l}}</option>
                                @foreach($datosLineas as $lineas)
                                <option value="{{$lineas->id_linea}}">{{$lineas->descripcion_l}}</option>
                                @endforeach
                            </select>
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('id_linea') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif 
                        </div>
                        <div class="col-12 mt-2">
                            <label for="clave_registro">Clave de registro<small class="text-danger">*</small> </label>
                            <input type="text" name="clave_registro" value="{{old('id_protocolo') ??$protocolo->clave_registro}}" class="form-control" placeholder="Clave registro">
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('clave_registro') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-2">
                            <label for="resumen">Resumen<small class="text-danger">*</small> </label>
                            <textarea  type="text" name="resumen" value="{{old('id_protocolo') ??$protocolo->resumen}}" class="form-control" placeholder="Resumen" rows="3">{{$protocolo->resumen}}</textarea>
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('resumen') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                    </div>
                </div>
                    <div class="modal-footer">   
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>
