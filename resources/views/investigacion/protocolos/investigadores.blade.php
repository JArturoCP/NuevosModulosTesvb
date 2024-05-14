<div class="modal fade text-start" id="modal-investigadores-{{$protocolo->id_protocolo}}" tabindex="-1" aria-labelledby="modal-investigadores-{{$protocolo->id_protocolo}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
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


                    @if($statusEdit)
                    <div class="col-sm-12 col-md-12 text-right mb-2">
                        <button type="button" id="botonmodal"  data-toggle="modal" data-target="#modal-investigador-create-{{$protocolo->id_protocolo}}" class="btn btn-primary btn-rounded btn-icon">
                            <i class="fas fa-plus-circle"></i> Agregar
                        </button>
                    </div>
                    @endif
                    @include("investigacion.protocolos.investigador-create")


                <div class="col-12 mt-3">
                    <div class="col-11 h5 mb-0 text-primary mb-2">
                        Investigadores
                    </div>

                    <div class="table-wrapper-scroll-y my-custom-scrollbar">
                        <table class="table table-striped mb-0">
                            <tbody>
                                <tr>
                                    <td>{{$protocolo->investigadorResponsable->user->name}}</td>
                                    <td>Responsable</td>
                                    <td></td>
                                </tr>
                                @foreach($protocolo->investigadorColaborador as $investigador)


                                    <tr>
                                    <td>
                                        {{$investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados'}}</td>

                                        <td>Colaborador</td>
                                        <td>
                                            @if($statusEdit)
                                                <div class="row justify-content-center">
                                                    <form action="{{ route('investigacion-g-protocolo.investigador-destroy', $protocolo->id_protocolo) }}" method="POST" class="eliminar-investigador">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" value="{{$investigador->id_investigador}}" name="id_investigador">
                                                        <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </div>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                                @foreach($protocolo->investigadorestudiante as $investigador)
                                    <tr>
                                        <td>{{$investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados'}}</td>
                                        <td>Estudiante Colaborador</td>
                                        <td>
                                                @if($statusEdit)
                                                <div class="row justify-content-center">
                                                    <form action="{{route('investigacion-g-protocolo.investigador-estudiante-destroy', $investigador->id_inv_estu)}}" method="POST" class="eliminar-investigador">
                                                        @csrf
                                                        <input type="hidden" value="{{$investigador->id_investigador}}" name="id_investigador">
                                                        <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </div>
                                            @endif

                                                @if($protocolo->asignacionEvaluacion)
                                                    @php
                                                        $ultimaEvaluacion = $protocolo->asignacionEvaluacion->evaluacion()->latest()->first();
                                                    @endphp

                                                    @if($ultimaEvaluacion->id_resultado != 8 && $ultimaEvaluacion->id_resultado != 3 && $ultimaEvaluacion->id_resultado != 1 || $ultimaEvaluacion->id_resultado == 2)
                                                        <div class="row justify-content-center">
                                                            <form action="{{route('investigacion-g-protocolo.investigador-estudiante-destroy', $investigador->id_inv_estu)}}" method="POST" class="eliminar-investigador">
                                                                @csrf
                                                                <input type="hidden" value="{{$investigador->id_investigador}}" name="id_investigador">
                                                                <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                @endif
                                        </td>
                                    </tr>
                                @endforeach

                                @foreach($protocolo->investigadoresExternos as $investigador)
                                <tr>
                                    <td>{{$investigador->nombre ?? 'Sin datos registrados'}}</td>
                                    <td>Externo</td>
                                    <td>
                                        @if($statusEdit)
                                            <div class="row justify-content-center">
                                                <form action="{{route('investigacion-g-investigador-e.destroy', $investigador->id_investigadorexterno)}}" method="POST" class="eliminar-investigador-externo">
                                                    {{ csrf_field() }}
                                                    {{ method_field('DELETE') }}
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

@push("scripts")
    @if(Session::has("open_modal_investigadores"))
        @if(Session::get("open_modal_investigadores")==$protocolo->id_protocolo)
            <script type="text/javascript">
                //new bootstrap.Modal(document.getElementById('modal-investigadores-{ {$protocolo->id_protocolo}}')).show();
                $('#modal-investigadores-{{$protocolo->id_protocolo}}').modal();
            </script>
        @endif
        @if (Session::has("error_user_register"))
            <script type="text/javascript">
                Swal.fire({
                    title: 'Registro no valido',
                    icon: 'error',
                    showCancelButton: true,
                    showConfirmButton: false,
                   // confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                   // confirmButtonText: 'Reactivar',
                    cancelButtonText: 'Cerrar'
                });
            </script>
        @endif

    @endif
    <script type="text/javascript">


        $('#modal-investigador-create-{{$protocolo->id_protocolo}}').on('show.bs.modal', function (event) {
            {{--  //$("#modal-investigador-create-{{$protocolo->id_protocolo}} input").val("");
            //$("#modal-investigador-create-{{$protocolo->id_protocolo}} textarea").val("");
            //$("#modal-investigador-create-{{$protocolo->id_protocolo}} select").val("");
            //$("#modal-investigador-create-{{$protocolo->id_protocolo}} input[type='checkbox']").prop('checked', false).change();
            --}}
        });
    </script>
@endpush


