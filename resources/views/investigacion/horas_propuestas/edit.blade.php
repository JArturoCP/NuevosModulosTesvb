@if(!$horasP)
    <div class="modal fade" id="modal_edit_horasP{{ $horasP->id_horasP}}" role="dialog">
        <div class="modal-dialog">
            <!-- Modal content-->
            <form method="POST"  action="{{route('investigacion-jd-horasPro.update',$horasP->id_horasP)}}" role="form" enctype="multipart/form-data">
                <input type="hidden" value="{{$horasP->id_horasP}}" name="id_horasP">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row col-4">
                            <h5 class="modal-title" id="exampleModalLongTitle">Editar propuesta de horas</h5>
                            <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body p-5">
                        <div class="row">
                            <div class="col-12">
                                <label for="cantidad_horas">Cantidad de Horas<small class="text-danger">*</small> </label>
                                {{ csrf_field() }}
                                {{ method_field('PATCH') }}
                                <input type="text" name="cantidad_horas" value="{{$horasP->cantidad_horas}}" class="form-control" placeholder="Cantidad horas">
                                @if(old("id_horasP") == $horasP->id_horasP)
                                    @error('cantidad_horas') <span class="text-danger">{{ $message }}</span> @enderror
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
