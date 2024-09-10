<div class="modal fade" id="modal-protocolo" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-g-protocolo.store') }}"  role="form" enctype="multipart/form-data">
            <input type="hidden" value="create" name="mode">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Agregar Nuevo Protocolo</h5>
                        <button type="button" class="close col-3"  data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        @if($convocatoria == null)
                        <div class="alert alert-danger" role="alert">
                        El protocolo no puede ser registrado, ya que no encuentra una convocatoria abierta.
                        </div>
                        @else
                        <div class="col-12 mt-2 mt-2">
                            <div class="form-group">
                              {{--!  <label for="convocatoria">Seleccionar Convocatoria:</label>
                                <select class="form-control" id="convocatoria" name="convocatoria">
                                    @foreach($convocatorias as $convocatoria)
                                        <option value="{{ $convocatoria->id_convocatoria }}">{{ $convocatoria->observaciones }}</option>
                                    @endforeach
                                </select>--}}
                                <label for="convocatoria">Selecciona una convocatoria:</label>
                                <select class="form-control" id="convocatoria" name="convocatoria">
                                    @foreach($convocatorias as $convocatoria)
                                        <option value="{{ $convocatoria->id_convocatoria }}">{{ $convocatoria->observaciones}} | {{ $convocatoria->estadoconv->desc_estado}}</option>
                                    @endforeach
                                </select>

                            </div>

                            <label for="titulo">Título del Proyecto<small class="text-danger">*</small> </label>
                            <textarea type="text" name="titulo"  class="form-control" placeholder="Título del proyecto" value="{{old('titulo') ?? ''}}"></textarea>
                            @if(old("mode")=='create')
                                @error('titulo') <span class="text-danger">El campo Título del proyecto es obligatorio</span> @enderror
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
                                @error('f_inicio') <span class="text-danger">El campo fecha de inicio es obligatorio</span> @enderror
                            @endif

                            {{-- <input type="date" class="datepicker" min="2022-09-01" max="2023-02-28" name="f_inicio" class="form-control" placeholder="DD/MM/YYYY" value="{{old('f_inicio') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('f_inicio') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                            --}}
                        </div>
                            <div class="col-6 mt-2">
                                <label for="date">Fecha Término<small class="text-danger">*</small></label>
                                <select class="form-control" name="f_fin">
                                    <option value="" selected disabled>Selecciona una Fecha de Término</option>
                                    @foreach($datesEnd->slice(0, 4) as $date)  <!-- slice para limitar a las primeras 4 fechas -->
                                    <option value="{{ $date }}" {{ old('f_fin') == $date ? 'selected' : '' }}>{{ $date }}</option>
                                    @endforeach
                                </select>
                            @if(old("mode")=='create')
                                @error('f_fin') <span class="text-danger">El campo fecha término es obligatorio</span> @enderror
                            @endif

                           {{-- <input type="date" class="datepicker" min="2022-09-01" max="2023-02-28" name="f_fin" class="form-control" placeholder="DD/MM/YYYY" value="{{old('f_fin') ?? ''}}">
                            @if(old("mode")=='create')
                                @error('f_fin') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                            --}}
                        </div>
                        <div class="col-12 mt-2">
                            <label for="date">Línea<small class="text-danger">*</small> </label>
                            <select class="form-control" name="id_linea" aria-label="Default select example" value="{{old('id_linea') ?? ''}}">
                                <option value="" selected disable>Selecciona Una Línea</option>
                                @foreach($datosLineas as $lineas)
                                    <option value="{{$lineas->id_linea}}"{{old('id_linea') == $lineas->id_linea? "selected":""}} >{{$lineas->descripcion_l}}->{{$lineas->nombre}}</option>
                                @endforeach
                            </select>
                            @if(old("mode")=='create')
                                @error('id_linea') <span class="text-danger">El campo línea es obligatorio</span> @enderror
                            @endif
                        </div>
                        <div class="col-12 mt-2">
                            <label for="resumen">Resumen 250 palabras<small class="text-danger">*</small> </label>
                            <textarea  type="text" name="resumen" class="form-control" placeholder="Resumen" rows="3" value="{{old('resumen') ?? ''}}"></textarea>
                            @if(old("mode")=='create')
                                @error('resumen') <span class="text-danger">El campo resumen es obligatorio</span> @enderror
                            @endif
                        </div>
                        @endif

                    </div>
                </div>
                <div class="modal-footer border-white">
                    <button type="submit" class="btn btn-default" data-dismiss="modal" >Cancelar</button>
                    @if($convocatoria != null)
                     <button type="submit" class="btn btn-primary">Guardar</button>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>




