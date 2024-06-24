@if($protocolosExtension->count()!=0)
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
            @foreach($protocolosExtension as $protocolo)
                <tr>

                    <td>{{$protocolo->titulo}}</td>
                    <td>{{$protocolo->clave_registro}}</td>
                    <td>{{$protocolo->linea->descripcion_l}}</td>
                    <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                    <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                    <td>
                        <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenSE{{ $loop->index }}" title="Ver resumen">Ver resumen</button>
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
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                    @endif
                                </i>
                            </a>
                            @include("investigacion.protocolos.productos-esperados")
                            <a href="#" data-toggle="modal"
                               data-target="#modal-investigadores-{{$protocolo->id_protocolo}}"
                               title="Investigadores" class="btn btn-warning position-relative mx-1">
                                <i class="fas fa-users text-light"></i>
                            </a>
                            @include("investigacion.protocolos.investigadores")

                            <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}"
                               class="btn btn-primary position-relative">
                                <i class="material-icons" title="Actividades"><i
                                        class="fas fa-clipboard"></i>
                                    @if(!$protocolo->actividadesPorMesesRegistradas)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                    @endif
                                </i>
                            </a>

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

                            <button class="btn" data-toggle="modal" data-target="#modalEva{{$protocolo->id_protocolo}}" title="Evaluar" style="background: #4cbe3a; color: white;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-text-fill" viewBox="0 0 16 16">
                                    <path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0M9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1M4.5 9a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1zM4 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 1 0-1h4a.5.5 0 0 1 0 1z"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @foreach($protocolosExtension as $index => $protocolo )
        <div class="modal fade" id="modalresumenSE{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenSETitle{{$index}}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalresumenSE{{ $index }}">Resumen</h5>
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

    @foreach($protocolosExtension as $index => $protocolo )
        <div class="modal fade" id="modalEva{{$protocolo->id_protocolo}}" tabindex="-1" role="dialog" aria-labelledby="modalEvaTitle{{$protocolo->id_protocolo}}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Evaluar</h5>
                        <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                    </div>
                    <div class="modal-body">
                        <div class="container">

                            <div class="row">
                                <div class="col">
                                    <label><strong>Justificación:</strong></label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <textarea class="form-control disabled" rows="9" readonly>{{$protocolo->solicitar_ampliacion}}</textarea>
                                </div>
                            </div>

                            <form method="post" action="{{ route('resumen-protocolos.evaluar_protocolo',$protocolo->id_protocolo) }}" enctype="multipart/form-data" id="soli_ampliacion" name="soli_ampliacion">
                                @csrf
                                @method('PUT')
                                <label><strong>Acuerdo:</strong></label>
                                @if($errors->has('acuerdo'))
                                    <div class="row">
                                        <div class="col">
                                            <span class="text-danger">El campo de acuerdo es obligatorio</span>
                                        </div>
                                    </div>
                                @endif
                                <textarea class="form-control" rows="4" id="acuerdo" name="acuerdo" placeholder="Escribe tu acuerdo aquí...">{{old('acuerdo')}} </textarea>
                                <label class="mt-2" for="dictamen"><strong>Dictamen:</strong></label>
                                @if($errors->has('acuerdo'))
                                    <div class="row">
                                        <div class="col">
                                            <span class="text-danger">El campo dictamen es obligatorio</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="dictamen" id="aceptado{{$index}}" value=5>
                                    <label class="form-check-label" for="aceptado{{$index}}">Aceptado</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="dictamen" id="rechazado{{$index}}" value=6>
                                    <label class="form-check-label" for="rechazado{{$index}}">Rechazado</label>
                                </div>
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
    @endforeach
@endif

@push("scripts")
    @if(Session::has("open_modal_evaluar"))
        @if(Session::get("open_modal_evaluar")==$protocolosExtension->id_protocolo)
            <script type="text/javascript">
                $('#modalEva{{$protocolosExtension->id_protocolo}}').modal();
            </script>
        @endif
    @endif
@endpush
