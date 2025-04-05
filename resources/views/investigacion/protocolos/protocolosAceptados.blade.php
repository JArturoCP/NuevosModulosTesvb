{{--De aqui para abajo es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
@if($proyectoAceptado->count()!=0)
    <div class="row pt-5 justify-content-center">
        <table class="table table-bordered w-100">
            <thead>
            <tr>
                <th class="text-center align-middle">Titulo</th>
                <th class="text-center align-middle">Clave registo</th>
                <th class="text-center align-middle">Linea</th>
                <th class="text-center align-middle">Fecha inicio</th>
                <th class="text-center align-middle">Fecha término</th>
                <th class="text-center align-middle">Resumen</th>
                <th class="text-center align-middle" style="max-width: 20%; min-width: 20%;">Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach($proyectoAceptado as $protocolo)
                <tr>
                    <td>{{$protocolo->titulo}}</td>
                    <td>{{$protocolo->clave_registro}}</td>
                    <td>{{$protocolo->linea->descripcion_l}}</td>
                    <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                    <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                    <td>
                        <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenAce{{ $loop->index }}" title="Ver resumen">Ver resumen</button>
                    </td>
                    <td>
                        @php $statusEdit=$protocolo->estado==1?true:false @endphp

                        <div class="justify-content-start row">
                            <!--Botones-->
                            <a href="#" data-toggle="modal"
                               data-target="#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}"
                               title="Tarjeta Técnica"
                               class="btn btn-light position-relative mx-1">
                                <i class="fas fa-tasks"></i>
                            </a>
                            @include("investigacion.protocolos.tarjeta-tecnica")

                            <a href="#" data-toggle="modal"
                               data-target="#modal-productos-esperados-{{$protocolo->id_protocolo}}"
                               title="Productos esperados"
                               class="btn btn-success position-relative mx-1">
                                <i class="fas fa-bookmark text-light">
                                    @if($protocolo->productosEsperados->count() == 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                    @endif
                                </i>
                            </a>
                            @include("investigacion.protocolos.productos-esperados")

                            <a href="#" data-toggle="modal"
                               data-target="#modal-investigadores-{{$protocolo->id_protocolo}}"
                               title="Investigadores" class="btn btn-warning position-relative mx-1">
                                <i class="fas fa-users text-light">
                                    @if($protocolo->investigadorestudiante->count() == 0 )
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                    @endif
                                </i>
                            </a>
                            @include("investigacion.protocolos.investigadores")

                            @if($statusEdit || $protocolo->estado==5)
                                <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}"
                                   class="btn btn-primary position-relative">
                                    <i class="material-icons" title="Actividades"><i
                                            class="fas fa-clipboard"></i>
                                        @if(!$protocolo->actividadesPorMesesRegistradas)
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                        @endif
                                    </i>
                                </a>
                            @endif

                            <!--Componente documento-->
                            @include('investigacion.componentes.documentos',
                                ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                    'propietario_id' => $protocolo->id_protocolo,
                                    'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                    'propietario' => $protocolo,
                                    'evaluacion' => true,
                                    'registro' => true])
                            <!--End componente documento-->

                            @if($statusEdit)
                                <a href="#" data-toggle="modal"
                                   data-target="#modal-edit-{{$protocolo->id_protocolo}}"
                                   title="Editar" class="btn btn-success mx-1"><i
                                        class="material-icons"><i
                                            class="fas fa-edit"></i></i></a>
                                @include("investigacion.protocolos.edit")
                            @endif

                            @if($statusEdit)
                                <form
                                    action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}"
                                    method="POST" class="eliminar-protocolo">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Eliminar"
                                            class="btn btn-danger mx-1"><i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif

                            @if($protocolo->productosEsperados->count() != 0 && $protocolo->investigadorestudiante->count()  != 0 && $protocolo->actividadesPorMesesRegistradas && $protocolo->documento && $protocolo->estado==1)
                                <form action="{{route("sendProtocoloEvaluacion",$protocolo)}}" method="post" class="enviar-a-evaluacion">
                                    @csrf
                                    @method("patch")
                                    <button type="submit" class="btn btn-success mx-1 mt-1" title="Enviar"><i class="fas fa-paper-plane"></i></button>
                                </form>
                            @endif

                            {{--@can('Ver-Informe')--}}
                            @if($inv_periodo_envio_inf && $protocolo->informe_ok == 0 && $protocolo->estado == 5)
                                <a class="btn btn-success mt-1 ml-1" title="Realizar informe" href="{{url("investigacion-jd-informe",$protocolo->id_protocolo)}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-plus-fill" viewBox="0 0 16 16">
                                        <path d="M10 .5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5.5.5 0 0 1-.5.5.5.5 0 0 0-.5.5V2a.5.5 0 0 0 .5.5h5A.5.5 0 0 0 11 2v-.5a.5.5 0 0 0-.5-.5.5.5 0 0 1-.5-.5"/>
                                        <path d="M4.085 1H3.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1h-.585q.084.236.085.5V2a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 2v-.5q.001-.264.085-.5M8.5 6.5V8H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V9H6a.5.5 0 0 1 0-1h1.5V6.5a.5.5 0 0 1 1 0"/>
                                    </svg>
                                </a>
                            @endif
                            {{--@endcan--}}

                            @if($statusConvocatoria)
                                <a href="#" title="Solicitar ampliación" data-toggle="modal"
                                   data-target="#modalsoli{{$protocolo->id_protocolo}}"
                                   class="btn btn-secondary mt-1 ml-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-triangle-fill" viewBox="0 0 16 16">
                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                    </svg>
                                </a>
                            @endif
    
                            <div class="modal fade text-start mt-5" id="modalsoli{{$protocolo->id_protocolo}}" tabindex="-1" aria-labelledby="modalsoli{{$protocolo->id_protocolo}}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <div class="row col-8">
                                                <h5 class="modal-title" id="exampleModalLongTitle">Solicitar ampliación </h5>
                                                <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="modal-body px-2 mb-3">
                                            <div class="row">
                                                <div class="col-12">
                                                    <form method="post" action="{{ route('investigacion-g-protocolo.solicitar_ampliacion',$protocolo->id_protocolo) }}" enctype="multipart/form-data" id="soli_ampliacion" name="soli_ampliacion">
                                                        @csrf
                                                        @method('PUT')
                                                        <label> Justificación</label>
                                                        @if($errors->has('motivo'))
                                                            <div class="row ml-5">
                                                                <div class="col ml-4">
                                                                    <span class="text-danger">La justificación es obligatoria</span>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <textarea class="form-control" style="width:75%; margin-left: auto; margin-right: auto;" id="motivo" name="motivo" rows="3">{{old('motivo')}}</textarea>
                                                        <label class="mt-5"> Fecha Ampliación</label>
                                                        @if($errors->has('fecha'))
                                                            <div class="row ml-5">
                                                                <div class="col ml-4">
                                                                    <span class="text-danger">La fecha es obligatoria</span>
                                                                </div>
                                                            </div>
                                                        @endif

                                                        <select class="form-control" style="width:75%; margin-left: auto; margin-right: auto;" id="fecha" name="fecha">
                                                            <option value="" selected disabled>Selecciona una Fecha de Ampliación</option>
                                                            @foreach($datesEnd as $date)
                                                                @php
                                                                    $date_inicio = Carbon\Carbon::create($protocolo->f_inicio);
                                                                    $date_fin = Carbon\Carbon::create($protocolo->f_fin);
                                                                    $end_date = Carbon\Carbon::create($date)
                                                                @endphp
                                                                @if($end_date->diffInDays($date_inicio) < 750 && $end_date > $date_fin)
                                                                    <option value="{{$date}}"{{old('fecha') == $date? "selected":""}}>{{$date}}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                        <div class="row justify-content-center mt-5">
                                                            <div class="col-6 text-center">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                                            </div>
                                                            <div class="col-6 text-center">
                                                                <button type="submit" class="btn btn-primary">Enviar</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @push("scripts")
                                <script type="text/javascript">
                                    new bootstrap.Modal(document.getElementById('modalsoli{{$protocolo->id_protocolo}}'));
                                </script>
                                @if(Session::has("open_modal_solicitud"))
                                    @if(Session::get("open_modal_solicitud")==$protocolo->id_protocolo)
                                        <script type="text/javascript">
                                            $('#modalsoli{{$protocolo->id_protocolo}}').modal();
                                        </script>
                                    @endif
                                @endif
                            @endpush

                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @foreach($proyectoAceptado as $index => $protocolo )
        <div class="modal fade" id="modalresumenAce{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenAceTitle{{$index}}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalresumenAce{{ $index }}">Resumen</h5>
                        <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <p class="text-justify">{{$protocolo->resumen}}</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
{{--De aqui para arriba es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}


{{--<div class="col-md-4 mb-5 ">
    <div class="card card-user border-bottom-primary">
        <div class="card-body" title="{{$protocolo->titulo}}">
            <div class="row no-gutters align-items-center mt-2">

                <div class="col mr-2">
                    <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                    <div class="text-md text-primary mb-1">Clave Registro:
                        <span
                            class="text-md mb-0 mr-3 text-secondary">{{$protocolo->clave_registro}}</span>
                    </div>
                    <div class="text-md text-primary mb-1">Línea:
                        <span
                            class="text-md mb-0 mr-3 text-secondary">{{$protocolo->linea->descripcion_l}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Fecha Inicio:
                        <span
                            class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Fecha Término:
                        <span
                            class="text-md mb-0 mr-3  text-secondary">{{date("j-m-Y",strtotime($protocolo->f_fin))}}</span>
                    </div>
                    <div class="text-md  text-primary mb-1">Resumen:
                        <span
                            class="text-md mb-0 mr-3  text-secondary">{{$protocolo->resumen}}</span>
                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer">
            @php $statusEdit=$protocolo->estado==1?true:false @endphp

            <div class="justify-content-start row">
                <!--Botones-->
                <a href="#" data-toggle="modal"
                   data-target="#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}"
                   title="Tarjeta Técnica"
                   class="btn btn-light position-relative mx-1">
                    <i class="fas fa-tasks"></i>
                </a>
                @include("investigacion.protocolos.tarjeta-tecnica")

                <a href="#" data-toggle="modal"
                   data-target="#modal-productos-esperados-{{$protocolo->id_protocolo}}"
                   title="Productos esperados"
                   class="btn btn-success position-relative mx-1">
                    <i class="fas fa-bookmark text-light">
                        @if($protocolo->productosEsperados->count() == 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                        @endif
                    </i>
                </a>
                @include("investigacion.protocolos.productos-esperados")
                <a href="#" data-toggle="modal"
                   data-target="#modal-investigadores-{{$protocolo->id_protocolo}}"
                   title="Investigadores" class="btn btn-warning position-relative mx-1">
                    <i class="fas fa-users text-light">

                        @if($protocolo->investigadorestudiante->count() == 0 )
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                        @endif
                    </i>
                </a>

                @include("investigacion.protocolos.investigadores")

                @if($statusEdit)
                    <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}"
                       class="btn btn-primary position-relative">
                        <i class="material-icons" title="Actividades"><i
                                class="fas fa-clipboard"></i>

                            @if(!$protocolo->actividadesPorMesesRegistradas)

                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                            @endif

                        </i>
                    </a>
                @endif
                <!--Componente documento-->

                @include('investigacion.componentes.documentos',
                    ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                        'propietario_id' => $protocolo->id_protocolo,
                        'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                        'propietario' => $protocolo,
                        'evaluacion' => true,
                        'registro' => true])

                <!--End componente documento-->
                @if($statusEdit)
                    <a href="#" data-toggle="modal"
                       data-target="#modal-edit-{{$protocolo->id_protocolo}}"
                       title="Editar" class="btn btn-success mx-1"><i
                            class="material-icons"><i
                                class="fas fa-edit"></i></i></a>
                    @include("investigacion.protocolos.edit")
                @endif
                @if($statusEdit)
                    <form
                        action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}"
                        method="POST" class="eliminar-protocolo">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Eliminar"
                                class="btn btn-danger mx-1"><i class="fas fa-trash"></i>
                        </button>
                    </form>

                @endif
                @if($protocolo->productosEsperados->count() != 0 && $protocolo->investigadorestudiante->count()  != 0 && $protocolo->actividadesPorMesesRegistradas && $protocolo->documento && $protocolo->estado==1)
                    <form action="{{route("sendProtocoloEvaluacion",$protocolo)}}" method="post" class="enviar-a-evaluacion">
                        @csrf
                        @method("patch")
                        <button type="submit" class="btn btn-success mx-1 mt-1" title="Enviar"><i class="fas fa-paper-plane"></i></button>
                    </form>
                @endif

                @can('Ver-Informe')
                    @if($inv_periodo_envio_inf && $protocolo->informe_ok == 0 && $protocolo->estado == 5)
                        <a class="btn btn-success" title="Realizar informe" href="{{url("investigacion-jd-informe",$protocolo->id_protocolo)}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-plus-fill" viewBox="0 0 16 16">
                                <path d="M10 .5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5.5.5 0 0 1-.5.5.5.5 0 0 0-.5.5V2a.5.5 0 0 0 .5.5h5A.5.5 0 0 0 11 2v-.5a.5.5 0 0 0-.5-.5.5.5 0 0 1-.5-.5"/>
                                <path d="M4.085 1H3.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1h-.585q.084.236.085.5V2a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 2v-.5q.001-.264.085-.5M8.5 6.5V8H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V9H6a.5.5 0 0 1 0-1h1.5V6.5a.5.5 0 0 1 1 0"/>
                            </svg>
                        </a>
                    @endif
                @endcan
            </div>
        </div>
    </div>
</div>
--}}
