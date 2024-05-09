<div class="modal fade" id="modal-edit-{{$protocolo->id_protocolo}}" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST"  action="{{route('investigacion-g-protocolo.update',$protocolo->id_protocolo)}}" role="form" enctype="multipart/form-data" class="editar">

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
                            <label for="titulo">Título del Proyecto<small class="text-danger">*</small> </label>
                            <input type="text" name="titulo" value="{{old('titulo') ?? $protocolo->titulo}}" class="form-control" placeholder="Título*">
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('titulo') <span class="text-danger">El campo título del proyecto es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-2">
                            <label for="date">Fecha de Inicio<small class="text-danger">*</small> </label>

                            <select class="form-control" name="f_inicio" aria-label="Default select example" value="{{old('f_inicio') ?? ''}}">
                                @foreach($datesStart as $date)
                                    <option value="{{$date}}" selected >{{$date}}</option>
                                    @break
                                @endforeach
                            </select>
                            @if(old("mode")=='create')

                                @error('f_inicio') <span class="text-danger">El campo fecha inicio es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-6 mt-2">
                            <label for="date"> Fecha Término<small class="text-danger">*</small> </label>

                            <select class="form-control" name="f_fin" aria-label="Default select example" value="{{old('f_fin') ?? ''}}">
                               {{-- <option value="{{old('f_fin') ?? $protocolo->f_fin}}" selected disabled>{{$protocolo->f_fin->format('d-m-Y')}}</option>--}}

                                @foreach($datesEnd as $date)
                                    <option value="{{$date}}" {{(old('f_fin') == $date)||($protocolo->f_fin->format('d-m-Y')==$date)? "selected":""}}>{{$date}}</option>
                                @endforeach
                            </select>
                            @if(old("mode")=='create')

                                @error('f_fin') <span class="text-danger">El campo fecha término es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-2">
                            <label for="linea">Línea<small class="text-danger">*</small> </label>

                            <select class="form-control" name="id_linea" aria-label=".form-select-lg example">
                              {{--  <option value="{{old('id_linea') ?? $protocolo->id_linea}}" selected disable>{{$protocolo->linea->descripcion_l}}</option>--}}
                                @foreach($datosLineas as $lineas)
                                <option value="{{$lineas->id_linea}}" {{(old('id_linea') == $lineas->id_linea)||($protocolo->id_linea==$lineas->id_linea)? "selected":""}}>{{$lineas->descripcion_l}}</option>

                                @endforeach
                            </select>
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('id_linea') <span class="text-danger">El campo línea es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-2">
                            <label for="resumen">Resumen 250 palabras<small class="text-danger">*</small> </label>
                            <textarea  type="text" name="resumen" value="{{old('resumen') ?? $protocolo->resumen}}" class="form-control" placeholder="Resumen" rows="3">{{$protocolo->resumen}}</textarea>
                            @if(old("id_protocolo")==$protocolo->id_protocolo)
                                @error('resumen') <span class="text-danger">El campo resumen es obligatorio</span> @enderror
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

@push("scripts")
    @if(Session::has("open_modal_edit_proto"))
        @if(Session::get("open_modal_edit_proto")==$protocolo->id_protocolo)
            <script type="text/javascript">
                $('#modal-edit-{{$protocolo->id_protocolo}}').modal();
            </script>
        @endif
    @endif
@endpush
