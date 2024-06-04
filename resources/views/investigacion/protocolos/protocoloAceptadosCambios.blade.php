{{--De aqui para abajo es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
@if($proyectoAceptadoconCambios->count()!=0)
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
            @foreach($proyectoAceptadoconCambios as $protocolo)
                <tr>
                    <td>{{$protocolo->titulo}}</td>
                    <td>{{$protocolo->clave_registro}}</td>
                    <td>{{$protocolo->linea->descripcion_l}}</td>
                    <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                    <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                    <td>
                        <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenAceC{{ $loop->index }}" title="Ver resumen">Ver resumen</button>
                    </td>
                    <td>
                        @php $statusEdit=$protocolo->estado==1||$protocolo->estado==7?true:false @endphp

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
                            @if($protocolo->productosEsperados->count() != 0 && $protocolo->investigadorestudiante->count()  != 0 && $protocolo->actividadesPorMesesRegistradas && $protocolo->documento && ($protocolo->estado==1||$protocolo->estado==8))
                                <form action="{{route("sendProtocoloEvaluacion",$protocolo)}}" method="post" class="enviar-a-evaluacion">
                                    @csrf
                                    @method("patch")
                                    <button type="submit" class="btn btn-success mx-1 mt-1" title="Enviar"><i class="fas fa-paper-plane"></i></button>

                                </form>
                            @endif
                            @if($protocolo->estado==8)
                                <a href="#" data-toggle="modal"
                                   data-target="#modal-resumen-resultados-{{$protocolo->id_protocolo}}"
                                   title="Comentarios"
                                   class="btn btn-warning position-relative mx-1">
                                    <i class="far fa-comment-dots"></i>
                                </a>
                                @include("investigacion.resultados.resume_resultados")
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @foreach($proyectoAceptadoconCambios as $index => $protocolo )
        <div class="modal fade" id="modalresumenAceC{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenAceCTitle{{$index}}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalresumenAceC{{ $index }}">Resumen</h5>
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
            @php $statusEdit=$protocolo->estado==1||$protocolo->estado==8?true:false @endphp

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
                @if($protocolo->productosEsperados->count() != 0 && $protocolo->investigadorestudiante->count()  != 0 && $protocolo->actividadesPorMesesRegistradas && $protocolo->documento && ($protocolo->estado==1||$protocolo->estado==8))
                    <form action="{{route("sendProtocoloEvaluacion",$protocolo)}}" method="post" class="enviar-a-evaluacion">
                        @csrf
                        @method("patch")
                        <button type="submit" class="btn btn-success mx-1 mt-1" title="Enviar"><i class="fas fa-paper-plane"></i></button>

                    </form>
                @endif
                @if($protocolo->estado==8)
                    <a href="#" data-toggle="modal"
                       data-target="#modal-resumen-resultados-{{$protocolo->id_protocolo}}"
                       title="Comentarios"
                       class="btn btn-warning position-relative mx-1">
                        <i class="far fa-comment-dots"></i>
                    </a>
                    @include("investigacion.resultados.resume_resultados")
                @endif
            </div>

        </div>
    </div>
</div>
--}}
