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

                <div class="row content-wrapper">
                    {{--   Estas tres lineas fueron las que quite para cambiar el formato de presentar la información de los protocolos
                    @foreach($proyectoCapura as $protocolo)
                        @include("investigacion.protocolos.protocolo")
                    @endforeach
                    --}}

                        {{--De aqui para abajo es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
                        <div class="row pt-5 justify-content-center">
                            <table class="table table-bordered">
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
                                            <button class="btn btn-warning" data-toggle="modal" data-target="#modalresumen{{ $loop->index }}" title="Ver resumen"><h6>Ver resumen</h6></button>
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
                                <div class="modal fade" id="modalresumen{{$index}}" tabindex="-1" role="dialog" aria-labelledby="modalresumensTitle{{$index}}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalresumenTitle{{ $index }}">Resumen</h5>
                                                <button type="button" class="btn btn-dark ml-auto" data-dismiss="modal"><strong>x</strong></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="container">
                                                    {{$protocolo->resumen}}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        @endforeach
                        {{--De aqui para arriba es lo que agregué para cambiar el formato de presentar la información de los protocolos--}}
                </div>
            </div>
        @endif

            {{--Enviados--}}
            <div class="tab-pane container fade" id="tabEnviados">
                <div class="row content-wrapper">
                    @foreach($proyectoEnviado as $protocolo)
                        @include("investigacion.protocolos.protocoloesEnviados")
                    @endforeach
                </div>
            </div>

            {{--Aceptados--}}
            <div class="tab-pane container fade" id="tabAceptado">
                <div class="row content-wrapper">
                    @foreach($proyectoAceptado as $protocolo)
                        @include("investigacion.protocolos.protocolosAceptados")
                    @endforeach
                </div>
            </div>

            {{--Rechazados--}}
            <div class="tab-pane container fade" id="tabRechazado">
                <div class="row content-wrapper">
                    @foreach($proyectoRechazado as $protocolo)
                        @include("investigacion.protocolos.protocolosAceptados")
                    @endforeach
                </div>
            </div>

            {{--AceptadoConCambios--}}
            <div class="tab-pane container fade" id="tabAceptadoconCambios">
                <div class="row content-wrapper">
                    @foreach($proyectoAceptadoconCambios as $protocolo)
                        @include("investigacion.protocolos.protocoloAceptadosCambios")
                    @endforeach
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
