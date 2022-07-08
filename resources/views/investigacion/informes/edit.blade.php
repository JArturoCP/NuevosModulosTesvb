<div class="modal fade" id="modal-edit-informe{{$informe->id_informe}}" role="dialog" >
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Editar datos de informe</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <form method="POST" action="{{route('investigacion-informe.update', $informe->id_informe)}}">
                    <input type="hidden" value="{{$informe->id_informe}}" name="id_informe">
                {{ csrf_field() }}
                {{method_field('PATCH')}}

                <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <label for="date">Fecha de inicio</label>
                                <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{$informe->fecha_inicio->format('Y-m-d')}}" class="form-control" style="width: 100%; display: inline;">
                                @if(old('id_informe')==$informe->id_informe)
                                    @error('fecha_inicio') <div class="alert alert-danger">{{ $message }}</div> @enderror
                                @endif
                            </div>
                            <div class="col-6">
                                <label for="date">Fecha fin</label>
                                <input type="date" name="fecha_fin" id="fecha_fin" value="{{$informe->fecha_fin->format('Y-m-d')}}" class="form-control" style="width: 100%; display: inline;">
                                @if(old('id_informe')==$informe->id_informe)
                                    @error('fecha_fin') <div class="alert alert-danger">{{ $message }}</div> @enderror
                                @endif
                            </div>
                        </div>
                        <br>
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" id="descripcion" value="{{$informe->descripcion}}" cols="50" rows="4"> {{$informe->descripcion}} </textarea>
                        {{-- <input type="text" name="descripcion" id="descripcion" value="{{$informe->descripcion}}" cols="50" rows="4"></textarea> --}}
                        @if(old('id_informe')==$informe->id_informe)
                            @error('descripcion') <div class="alert alert-danger">{{ $message }}</div> @enderror
                        @endif

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>