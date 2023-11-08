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
                    @foreach($proyectoCapura as $protocolo)
                        @include("investigacion.protocolos.protocolo")

                    @endforeach
                </div>
            </div>
        @endif

            {{--Enviados--}}
            <div class="tab-pane container fade" id="tabEnviados">
                @foreach($proyectoEnviado as $protocolo)
                    <div class="card">
                        <div class="card-body">
                            @include("investigacion.protocolos.protocoloesEnviados")
                        </div>
                    </div>
                @endforeach
            </div>

            {{--Aceptados--}}
            <div class="tab-pane container fade" id="tabAceptado">
                @foreach($proyectoAceptado as $protocolo)
                    <div class="card">
                        <div class="card-body">
                            @include("investigacion.protocolos.protocolosAceptados")
                        </div>
                    </div>
                @endforeach
            </div>

            {{--Rechazados--}}
            <div class="tab-pane container fade" id="tabRechazado">
                @foreach($proyectoRechazado as $protocolo)
                    <div class="card">
                        <div class="card-body">
                            @include("investigacion.protocolos.protocolosAceptados")
                        </div>
                    </div>
                @endforeach
            </div>

            {{--AceptadoConCambios--}}
            <div class="tab-pane container fade" id="tabAceptadoconCambios">
                @foreach($proyectoAceptadoconCambios as $protocolo)
                    <div class="card">
                        <div class="card-body">
                            @include("investigacion.protocolos.protocoloAceptadosCambios")
                        </div>
                    </div>
                @endforeach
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
            </div>
--}}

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
