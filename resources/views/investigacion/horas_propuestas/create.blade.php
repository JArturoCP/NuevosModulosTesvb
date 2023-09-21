<div class="modal fade" id="modal-horasPro" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <form method="POST" action="{{ route('investigacion-jd-horasPro.store') }}"  role="form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="create" name="mode">

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title">Agregar Propuesta de Horas</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>

                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="id_investigador">Investigador  <small class="text-danger">*</small> </label>
                            <input type="text" name="id_investigador" class="form-control" placeholder="Buscar investigador">
                            @if(old("mode")=='create')
                                @error('id_investigador') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>


                        <div class="col-12">
                            <label for="cantidad_horas">Cantidad de horas  <small class="text-danger">*</small> </label>
                            <input type="text" name="cantidad_horas" class="form-control" placeholder="Ingresar horas">
                            @if(old("mode")=='create')
                                @error('cantidad_horas') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-white">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </form>
    </div>
</div>
