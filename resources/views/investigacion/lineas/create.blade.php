

<div class="modal fade" id="modal_lineas" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-jefe-de-departamento-linea.store') }}"  role="form" enctype="multipart/form-data">
            <input type="hidden" value="create" name="mode">
        @csrf
            <div class="modal-content">
            <div class="modal-header">
                <div class="row col-4">
                    <h5 class="modal-title" id="exampleModalLongTitle">Agregar nueva linea</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <form action="">
                    <div class="row">
                        <div class="col-12">
                            <label for="date">Descripción</label>
                            <input type="text" name="descripcion_l" class="form-control" placeholder="Escribe el texto*">
                            @if (old("mode")=='create')
                                @error('descripcion_l')<div class="text-danger">{{$message}}</div>@enderror
                            @endif
                        </div>
                    </div>
                    <label for="date">Id Carrera</label>
                    <select class="form-control" name="id_carrera" aria-label="Default select example">
                        <option value="" selected disable>Selecciona una carrera</option>
                        @foreach($lineas as $linea)
                        <option value="{{$linea->id_carrera}}">{{$linea->carrera->nombre}}</option>
                        @endforeach
                    </select>
                            {{-- <input type="text" name="id_carrera" class="form-control" placeholder="Escribe el texto*"> --}}
                            @if (old("mode")=='create')
                                @error('id_carrera')<div class="text-danger">{{$message}}</div>@enderror
                            @endif
                        </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </div>
    </div>
</div>
