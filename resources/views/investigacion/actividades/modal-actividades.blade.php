
<div class="modal fade text-start" id="modal-actividades-{{$mes['mes']}}" tabindex="-1" aria-labelledby="modal-actividades-{{$mes['mes']}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-8">
                    <h5 class="modal-title" id="exampleModalLongTitle">Actividades {{$mes['mes']}}</h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body px-2 mb-3">
                <div class="col-12 mt-3">
                    <div class="table-wrapper-scroll-y my-custom-scrollbar">
                        <table id="table-actividades" class="table table-striped hover" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Descripción</th>
                                    <th class="text-center">Fecha de Inicio</th>
                                    <th class="text-center">Fecha de Finalizacion</th>
                                    <th class="text-center">Monto Solicitado</th>
                                    <th class="text-center">Evidencia Comprobatoria</th>
                                    <th class="text-center">Colaboración</th>
                                    <th class="text-center">
                                        {{--@if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2)) --}}
                                            Acciones</th>
                                        {{--@endif --}}

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mes['actividades'] as $actividad)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration}}</td>
                                        <td>{{ $actividad->descripcion}}</td>
                                        <td class="text-center text-primary">{{ $actividad->f_inicial}}</td>
                                        <td class="text-center text-primary">{{ $actividad->f_final }}</td>
                                        <td class="text-center">$ {{ $actividad->monto_solicitado }}.00</td>
                                        <td class="text-center"> {{ $actividad->etiqueta}}</td>
                                        <td class="text-center">{{$actividad->colaboracion==1?"Si":"No"}}</td>
                                        <td>
<<<<<<< HEAD
                                            <div class="m-2">
                                                <form action="{{ route('investigacion-g-actividad.destroy', $actividad->id_actividad) }}" method="POST" class="eliminar-actividad">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" style="padding: 0.1rem 0.5rem; font-size: 10px;" title="Eliminar"><i class="fas fa-trash-alt"></i>Eliminar</button>
                                                </form>
                                            </div>

                                        </td>
                                    </tr>
=======
                                            @if($protocolo->asignacionEvaluacion == null || ($protocolo->asignacionEvaluacion->evaluacion && $protocolo->asignacionEvaluacion->evaluacion->id_resultado == 2))
<<<<<<< HEAD
=======
                                                <div class="row justify-content-center">
                                                        <div class="m-2 ">
                                                            @include('investigacion.componentes.documentos-actividades',
                                                                ['modal' => 'documento-actividades-'.$actividad->id_actividad,
                                                                'propietario_id' => $actividad->id_actividad,
                                                                'propietario_type' => 'App\Models\investigacion\InvActividad',
                                                                'propietario' => $actividad,
                                                                'class_boton' => 'btn-sm',
                                                                'evaluacion' => false])
                                                        </div>
                                                    <div class="m-2">
                                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6 || $protocolo->asignacionEvaluacion->evaluacion->id_resultado==7 || $protocolo->asignacionEvaluacion->evaluacion->id_resultado==2) --}}

                                                                <button type="button" data-toggle = "modal" data-target = "#modal-edit{{ $actividad->id_actividad}}"  data-placement="bottom" title="Editar" type="button" class="btn btn-sm btn-success">
                                                                <i class="far fa-edit"></i>
                                                            {{--@endif
                                                        @endif--}}
                                                        </button>
                                                        @include("investigacion.actividades.edit",['mes'=>$mes])
                                                    </div>

>>>>>>> eadad18d2e61a2f787e761d62bbe221519d9423b
                                                    <div class="m-2">
                                                        {{--@if($protocolo->asignacionEvaluacion && $protocolo->asignacionEvaluacion->evaluacion)
                                                            @if($protocolo->asignacionEvaluacion->evaluacion->id_resultado == 6 || $protocolo->asignacionEvaluacion->evaluacion->id_resultado==7 || $protocolo->asignacionEvaluacion->evaluacion->id_resultado==2) --}}
                                                                <form action="{{route('investigacion-g-actividad.destroy',$actividad->id_actividad)}}" method="POST" class="eliminar-actividad">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm " title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                                </form>
                                                           {{-- @endif
                                                        @endif --}}
                                                    </div>
                                            @endif
                                                </div>
                    </tr>
>>>>>>> 4bfdff57290851570e32ef91d99e410014618ad6
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="modal fade text-start" id="modal-actividades" tabindex="-1" aria-labelledby="modal-actividades" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            "dsf"
        </div>
    </div>
</div>

{{--@if($errors->any() && old("propietario_id"))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('documento-convocatoria-{{old("propietario_id")}}')).show();
        </script>
    @endpush
@endif--}}
@section('js')
    <script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>

@endsection

