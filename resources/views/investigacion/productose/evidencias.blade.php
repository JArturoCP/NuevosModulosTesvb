<div class="modal fade text-start" id="modal-evidencias-producto{{ $producto->id_productose}}" tabindex="-1" aria-labelledby="modal-evidencias-producto{{ $producto->id_productose}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-8">
                    <h5 class="modal-title" id="exampleModalLongTitle">{{$producto->descripcion_pe}}</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body px-2 mb-3">
                <div class="col-sm-12 col-md-12 text-right mb-2">
                    <button type="button"  data-toggle="modal" data-target="#modal-evidencia{{$producto->id_productose}}" class="btn btn-primary btn-rounded btn-icon">
                        <i class="fas fa-plus-circle"></i> Agregar
                    </button>
                </div>
                <div class="col-12 mt-3">
                    <div class="col-11 h5 mb-0 text-primary mb-2">
                        Documento Comprobatorio
                    </div>

                    <div class="table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-striped mb-0">
                            <tbody>
                                @foreach($producto->evidencias as $evidencia)
                                <tr>
                                    <td>{{$evidencia->descripcion_ev}}</td>
                                    <td>
                                        <div class="row justify-content-end">
                                            <form action="{{route('investigacion-jd-evidencia.destroy', $evidencia->id_evidencia )}}" method="POST" class="eliminar-producto">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
