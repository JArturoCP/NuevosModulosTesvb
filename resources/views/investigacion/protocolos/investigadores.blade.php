<div class="modal fade text-start" id="modal-investigadore-{{$protocolo->id_protocolo}}" tabindex="-1" aria-labelledby="modal-investigadore-{{$protocolo->id_protocolo}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-8">
                    <h5 class="modal-title" id="exampleModalLongTitle">{{$protocolo->titulo}}</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body px-2 mb-3">
                @if($protocolo->asignacionEvaluacion == null)
                    <div class="col-sm-12 col-md-12 text-right mb-2">
                        <button type="button"  data-toggle="modal" data-target="#modal-investigador" class="btn btn-primary btn-rounded btn-icon">
                            <i class="fas fa-plus-circle"></i> Agregar
                        </button>
                    </div> 
                    @include("investigacion.protocolos.investigador-create")
                @endif
                <div class="col-12 mt-3">
                    <div class="col-11 h5 mb-0 text-primary mb-2">
                        Investigadores
                    </div>

                    <div class="table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-striped mb-0">
                            <tbody>
                                @foreach($protocolo->investigadores as $investigador)
                                <tr>
                                    <td>{{$investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados'}}</td>
                                    <td>{{$investigador->rol->descripcion_r}}</td>
                                    <td>
                                        @if($protocolo->asignacionEvaluacion == null && $investigador->id_rol != 3)
                                            <div class="row justify-content-center">
                                                <form action="{{route('investigacion-g-protocolo.investigador-destroy', $protocolo->id_protocolo)}}" method="POST" class="eliminar-investigador">
                                                    @csrf
                                                    <input type="hidden" value="{{$investigador->id_investigador}}" name="id_investigador">
                                                    <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </div>
                                        @endif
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