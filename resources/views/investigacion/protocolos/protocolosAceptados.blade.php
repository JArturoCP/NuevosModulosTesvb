
<div class="col-md-4 mb-5 ">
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

                {{--@can('Ver-Informe')--}}
                    @if($inv_periodo_envio_inf && $protocolo->informe_ok == 0 && $protocolo->estado == 5)
                        <a class="btn btn-success" title="Realizar informe" href="{{url("investigacion-jd-informe",$protocolo->id_protocolo)}}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard2-plus-fill" viewBox="0 0 16 16">
                                <path d="M10 .5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5.5.5 0 0 1-.5.5.5.5 0 0 0-.5.5V2a.5.5 0 0 0 .5.5h5A.5.5 0 0 0 11 2v-.5a.5.5 0 0 0-.5-.5.5.5 0 0 1-.5-.5"/>
                                <path d="M4.085 1H3.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1h-.585q.084.236.085.5V2a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 2v-.5q.001-.264.085-.5M8.5 6.5V8H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V9H6a.5.5 0 0 1 0-1h1.5V6.5a.5.5 0 0 1 1 0"/>
                            </svg>
                        </a>
                    @endif
                {{--@endcan--}}

                {{--        @if($protocolo->informe_ok >= 1 && $protocolo->estado == 5)
                            <a class="btn btn-secondary" title="Imprimir informe" href="{{url("generarpdf/pdfinforme",126)}}" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                    <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                    <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                </svg>
                            </a>
                        @endif

                                    <a class="btn btn-success" title="Seguimientos" href="{{url("seguimiento-protocolo",$protocolo->id_protocolo)}}">
                                    <i class="fas fa-arrow-circle-right"></i>
                                </a>
                --}}
            </div>
        </div>
    </div>
</div>
