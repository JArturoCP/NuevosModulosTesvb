@extends('layouts.template')

@section('template_title')
    Protocolos
@endsection

@push('scripts')
    <script type="text/javascript">
        var datasrcAlumno ={!!$usuarios_alumnos!!}

    </script>
    <script type="text/javascript">
        var datasrcDocente ={!!$usuarios_docentes!!}
    </script>
@endpush

@section('content')

    {{--@if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('comite'))--}}

    <ul class="nav nav-pills">
        @if($convocatoria!=null)
           {{--@if($convocatoria->id_estado==1||$convocatoria->id_estado==3) --}}
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="pill" href="#tabRegistroProtocolo">Captura de protocolos</a>
                </li>
            {{--@endif--}}
        @endif

            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" href="#tabEnviados">Enviados</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" href="#tabAceptado">Aceptado</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" href="#tabRechazado">Rechazado</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" href="#tabAceptadoconCambios">Aceptado con Cambios</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="pill" href="#tabExtensionVigencia">Extensión de Vigencia</a>
            </li>
        {{--Seguimiento de proyecto
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabSeguimientoProyecto">Seguimiento proyectos</a>
        </li>
--}}
    </ul>

    <!--Tab Panes-->
    <div class="tab-content">
        @if($convocatoria!=null)
            {{--@if($convocatoria->id_estado==1||$convocatoria->id_estado==3) --}}
            <div class="tab-pane container active" id="tabRegistroProtocolo">
                <div class="col-sm-12 col-md-12 text-right mb-2">
                    <button type="button" id="botonmodal_protocolo" data-toggle="modal"
                            title="Agregar nuevo protocolo" data-target="#modal-protocolo"
                            class="btn btn-primary btn-rounded btn-icon">
                        <i class="fas fa-plus-circle"></i> Agregar
                    </button>
                </div>

                {{--Protocolos captura--}}
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoCapura as $protocolo)
                        @include("investigacion.protocolos.protocolo")
                    @endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}

                    {{--De aqui para abajo es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
                    @if($proyectoCaputuraCount!=0)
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

                                    @foreach($proyectoCapura as $protocolo)
                                        <tr>
                                            <td>{{$protocolo->titulo}}</td>
                                            <td>{{$protocolo->clave_registro}}</td>
                                            <td>{{$protocolo->linea->descripcion_l}}</td>
                                            <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                                            <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                                            <td>
                                                <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenCap{{ $loop->index }}" title="Ver resumen">Ver resumen</button>
                                            </td>
                                            <td>
                                                <div class="row">
                                                    @php $statusEdit=$protocolo->estado==1||$protocolo->estado==8?true:false @endphp

                                                    <a href="#" data-toggle="modal"
                                                       data-target="#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}"
                                                       title="Tarjeta Técnica"
                                                       class="btn btn-light position-relative" style="margin: 3px;">
                                                        <i class="fas fa-tasks"></i>
                                                    </a>
                                                    @include("investigacion.protocolos.tarjeta-tecnica")

                                                    <a href="#" data-toggle="modal"
                                                       data-target="#modal-productos-esperados-{{$protocolo->id_protocolo}}"
                                                       title="Productos esperados"
                                                       class="btn btn-success position-relative" style="margin: 3px;">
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
                                                       title="Investigadores" class="btn btn-warning position-relative" style="margin: 3px;">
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
                                                           class="btn btn-primary position-relative" style="margin: 3px;">
                                                            <i class="material-icons" title="Actividades"><i
                                                                    class="fas fa-clipboard"></i>
                                                                @if(!$protocolo->actividadesPorMesesRegistradas)
                                                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">!</span>
                                                                @endif
                                                            </i>
                                                        </a>
                                                    @endif

                                                    <!--Componente documento-->
                                                    <a class="" style="margin: 3px;">
                                                        @include('investigacion.componentes.documentos',
                                                            ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                                                'propietario_id' => $protocolo->id_protocolo,
                                                                'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                                                'propietario' => $protocolo,
                                                                'evaluacion' => true,
                                                                'registro' => true])
                                                    </a>
                                                    <!--End componente documento-->

                                                    @if($statusEdit)
                                                        <a href="#" data-toggle="modal"
                                                           data-target="#modal-edit-{{$protocolo->id_protocolo}}"
                                                           title="Editar" class="btn btn-success position-relative" style="margin: 3px;"><i
                                                                class="material-icons"><i
                                                                    class="fas fa-edit"></i></i></a>
                                                        @include("investigacion.protocolos.edit")
                                                    @endif

                                                    @if($statusEdit)
                                                        <a class="" style="margin: 3px;">
                                                            <form
                                                                action="{{route('investigacion-g-protocolo.destroy', $protocolo->id_protocolo )}}"
                                                                method="POST" class="eliminar-protocolo">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" title="Eliminar"
                                                                        class="btn btn-danger position-relative"><i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </a>
                                                    @endif

                                                    @if($protocolo->productosEsperados->count() != 0 && $protocolo->investigadorestudiante->count()  != 0 && $protocolo->actividadesPorMesesRegistradas && $protocolo->documento && ($protocolo->estado==1||$protocolo->estado==8))
                                                        <a class="" style="margin: 3px;">
                                                            <form action="{{route("sendProtocoloEvaluacion",$protocolo)}}" method="post" class="enviar-a-evaluacion">
                                                                @csrf
                                                                @method("patch")
                                                                <button type="submit" class="btn btn-success position-relative" title="Enviar"><i class="fas fa-paper-plane"></i></button>
                                                            </form>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @foreach($proyectoCapura as $index => $protocolo )
                                <div class="modal fade" id="modalresumenCap{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenCapTitle{{$index}}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalresumenCapTitle{{ $index }}">Resumen</h5>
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
                </div>
            </div>
        @endif

            {{--Enviados--}}
            <div class="tab-pane container fade" id="tabEnviados">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoEnviado as $protocolo)
                        @include("investigacion.protocolos.protocoloesEnviados")
                    @endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}

                    {{--De aqui para abajo es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
                    @if($proyectoEnviado->count()!=0)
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

                                    @foreach($proyectoEnviado as $protocolo)
                                        <tr>
                                            <td>{{$protocolo->titulo}}</td>
                                            <td>{{$protocolo->clave_registro}}</td>
                                            <td>{{$protocolo->linea->descripcion_l}}</td>
                                            <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                                            <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                                            <td>
                                                <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenEnv{{ $loop->index }}" title="Ver resumen">Ver resumen</button>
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

                                                    @if($statusEdit)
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
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @foreach($proyectoEnviado as $index => $protocolo )
                            <div class="modal fade" id="modalresumenEnv{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenEnvTitle{{$index}}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalresumenEnv{{ $index }}">Resumen</h5>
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
                </div>
            </div>

            {{--Aceptados--}}
            <div class="tab-pane container fade" id="tabAceptado">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoAceptado as $protocolo)
                        @include("investigacion.protocolos.protocolosAceptados")
                    @endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}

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


                                                    <a href="#" title="Solicitar ampliación" data-toggle="modal"
                                                       data-target="#modalsoli{{$protocolo->id_protocolo}}"
                                                       class="btn btn-secondary mt-1 ml-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-triangle-fill" viewBox="0 0 16 16">
                                                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                                        </svg>
                                                    </a>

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
                </div>
            </div>

            {{--Rechazados--}}
            <div class="tab-pane container fade" id="tabRechazado">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoRechazado as $protocolo)
                        @include("investigacion.protocolos.protocolosAceptados")
                    @endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}

                    {{--De aqui para abajo es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
                    @if($proyectoRechazado->count()!=0)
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
                                @foreach($proyectoRechazado as $protocolo)
                                    <tr>
                                        <td>{{$protocolo->titulo}}</td>
                                        <td>{{$protocolo->clave_registro}}</td>
                                        <td>{{$protocolo->linea->descripcion_l}}</td>
                                        <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                                        <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                                        <td>
                                            <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenRec{{ $loop->index }}" title="Ver resumen">Ver resumen</button>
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

                                                @if($statusEdit)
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
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @foreach($proyectoRechazado as $index => $protocolo )
                            <div class="modal fade" id="modalresumenRec{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenRecTitle{{$index}}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalresumenRec{{ $index }}">Resumen</h5>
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
                </div>
            </div>

            {{--AceptadoConCambios--}}
            <div class="tab-pane container fade" id="tabAceptadoconCambios">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que ya estaban antes de cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoAceptadoconCambios as $protocolo)
                        @include("investigacion.protocolos.protocoloAceptadosCambios")
                    @endforeach
                    De aqui para arriba es lo que ya estaba antes de cambiar el formato de presentar la información de los protocolos--}}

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
                                            <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenAceC{{ $loop->index }}" title="Ver resumen"><h6>Ver resumen</h6></button>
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
                </div>
            </div>

            {{--Extensión de Vigencia--}}
            <div class="tab-pane container fade" id="tabExtensionVigencia">
                <div class="row content-wrapper">
                    {{--De aqui para abajo es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
                    @if($proyectoExtensionVigencia->count()!=0)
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
                                @foreach($proyectoExtensionVigencia as $protocolo)
                                    <tr>
                                        <td>{{$protocolo->titulo}}</td>
                                        <td>{{$protocolo->clave_registro}}</td>
                                        <td>{{$protocolo->linea->descripcion_l}}</td>
                                        <td>{{date("j-m-Y",strtotime($protocolo->f_inicio))}}</td>
                                        <td>{{date("j-m-Y",strtotime($protocolo->f_fin))}}</td>
                                        <td>
                                            <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumenVigen{{ $loop->index }}" title="Ver resumen"><h6>Ver resumen</h6></button>
                                        </td>
                                        <td>
                                            @php $statusEdit=$protocolo->estado==1||$protocolo->estado==14?true:false @endphp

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
                                                   class="btn btn-success position-relative" style="margin: 3px;">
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


                                                @if($statusEdit)
                                                    <a href="{{ route('investigacion-g-actividades.protocolo', $protocolo->id_protocolo) }}"
                                                       class="btn btn-primary position-relative" style="margin: 3px;">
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

                                                @if($protocolo->actividadesPorMesesRegistradas)
                                                    <a class="btn btn-secondary" title="Imprimir informe" href="{{url("generarpdf/pdfprotocolovigencia",$protocolo->id_protocolo)}}" target="_blank">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer-fill" viewBox="0 0 16 16">
                                                            <path d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1"/>
                                                            <path d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
                                                        </svg>
                                                    </a>
                                                @endif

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

                                                @if($protocolo->productosEsperados->count() != 0 && $protocolo->investigadorestudiante->count()  != 0 && $protocolo->actividadesPorMesesRegistradas && $protocolo->documento && ($protocolo->estado==1 || $protocolo->estado == 14))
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

                                                {{--
                                                <a href="#" title="Solicitar ampliación" data-toggle="modal"
                                                   data-target="#modalsoli{{$protocolo->id_protocolo}}"
                                                   class="btn btn-secondary mt-1 ml-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-triangle-fill" viewBox="0 0 16 16">
                                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
                                                    </svg>
                                                </a>
                                                --}}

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
                                                                        <form method="post" action="{{ route('investigacion-g-protocolo.edit', $protocolo) }}" enctype="multipart/form-data" id="soli_ampliacion">
                                                                            @csrf
                                                                            @method('PUT')
                                                                            <div class="form-group">
                                                                                <label for="motivo">Justificación</label>
                                                                                <center>
                                                                                    <textarea class="form-control" style="width:75%" id="motivo" name="motivo" rows="3" required></textarea>
                                                                                </center>
                                                                            </div>
                                                                            <div class="row justify-content-center mt-5">
                                                                                <div class="col-6 text-center">
                                                                                    <button type="submit" class="btn btn-primary">Enviar</button>
                                                                                </div>
                                                                                <div class="col-6 text-center">
                                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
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
                                                @endpush

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @foreach($proyectoExtensionVigencia as $index => $protocolo )
                            <div class="modal fade" id="modalresumenVigen{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumenVigenTitle{{$index}}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalresumenVigen{{ $index }}">Resumen</h5>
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
                </div>
            </div>

            {{--seguimiento de proyectos
            <div class="tab-pane container fade" id="tabRechazado">
                @foreach($proyectoRechazado as $protocolo)
                    <div class="card">
                        <div class="card-body">
                            @include("investigacion.protocolos.protocolosRechazados")
                        </div>
                    </div>
                @endforeach
            </div>--}}

    </div>
    <!--fin Tab Panes-->

{{--proyectos--}}
@include("investigacion.protocolos.create")
@endsection

@section('validate')

    @if($errors->any() && old("mode")=='producto-esperado-create'))
    @push("scripts")
        <script type="text/javascript">
            new bootstrap.Modal(document.getElementById('modal-productos-esperados-{{old("id_protocolo")}}')).show();
            new bootstrap.Modal(document.getElementById('modal-productos-esperados-create-{{old("id_protocolo")}}')).show();
        </script>
    @endpush
    @elseif($errors->any() && (old("id_rol") || old("mode")=='investigador-externo'))
        @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('modal-investigadores-{{old("id_protocolo")}}')).show();
                new bootstrap.Modal(document.getElementById('modal-investigador')).show();
            </script>
        @endpush
    @elseif($errors->any() && old("id_protocolo"))
        @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('modal-edit-{{old("id_protocolo")}}')).show();
            </script>
        @endpush
    @elseif($errors->any() && old("propietario_id"))
        @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('documento-convocatoria-{{old("propietario_id")}}')).show();
            </script>
        @endpush
    @elseif($errors->any() && old("id_rol"))
        @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('modal-investigadores-{{old("id_protocolo")}}')).show();
                new bootstrap.Modal(document.getElementById('modal-investigador')).show();
            </script>
        @endpush
    @elseif($errors->any())
        @push("scripts")
            <script type="text/javascript">
                new bootstrap.Modal(document.getElementById('modal-protocolo')).show();
            </script>
        @endpush
    @endif
    @error('documento')
    @push("scripts")
        <script type="text/javascript">
            toastr["error"]("{{$message}}", "Atencion")
        </script>

    @endpush
    @enderror
@endsection

@push('scripts')
    <script type="text/javascript">
        $('.eliminar-protocolo').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Esta seguro de eliminar este registro?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });

        $('.editar').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Si modificas la vigencia del proyecto corres el ' +
                    'riesgo de que se borren los productos y actividades asignadas',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Entendido'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });

        $('.eliminar-documento').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Esta seguro de eliminar este documento?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });

        $('.eliminar-investigador').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Esta seguro de eliminar este documento?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            })
        });

        $('.eliminar-investigador-externo').submit(function (e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Esta seguro de eliminar este documento?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });

    //utilizado
    $('.enviar-a-evaluacion').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Seguro de enviar protocolo? Una vez enviado no se podrán hacer cambios',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Enviar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
    $('.reactivar').submit(function(e){
        e.preventDefault();
        Swal.fire({
            title: '¿Esta seguro de Reenviar su protocolo?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Reactivar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        })
    });
        {{--
    document.getElementById('Enviar a Evaluacion').addEventListener('click',function (){
        var palomita=document.createElement('div');
        palomita.id='palomita';

        setTimeout(function () {
                palomita.remove();
            },1000);
        document.body.appendChild(palomita);
    });
--}}
        $(function () {

            const $modal_protocolo = $('#modal-protocolo');
            const $botonmodal_protocolo = $('#botonmodal_protocolo');

            $botonmodal_protocolo.on('click', function () {
                $modal_protocolo.modal('show');
            });

            $modal_protocolo.on('hidden.bs.modal', function (event) {
                const $formulario = $modal_protocolo.find('form');
                //console.log($formulario);
                $formulario[0].reset();
            });

        });


    </script>
@endpush
