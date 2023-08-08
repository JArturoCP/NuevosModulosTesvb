<div class="modal fade" id="modal-edit-file{{$convenio->id_proyectov}}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{route('investigacion-jd-convenios.update', $convenio) }}"  role="form" enctype="multipart/form-data">

            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" name="editFile" value="{{$convenio->id_proyectov}}">

            <input type="hidden" name="edicion" value="2">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar Convenio</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                            <label for="convenio">Convenio <small class="text-danger">*</small></label>
                            <input type="file" name="convenio" id="convenio" class="form-control" value=""{{old('convenio')}}"  >
                            @if($errors->any())
                                @error('convenio') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-white">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>


