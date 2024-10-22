@extends('layouts.template')
@section('template_title')
    Temario
@endsection
@php
    $id = session()->get("id");
    $unidad_abierta = session()->get('unidad_abierta');
@endphp
@section('content')
    <section class="content container-fluid">
        <header class="w3-container" style="background-color: #1a386a">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="color:white;font-size: 1.75rem;">Temario</h1>
            </div>
        </header>
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{ $message }}</p>
            </div>
        @endif
        @if ($message = Session::get('error'))
            <div class="alert alert-danger">
                <p>{{ $message }}</p>
            </div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th scope="col">Programa</th>
                <td>{{ $datos_mat[0]->nombre }}</td>
                <th scope="col">Semestre</th>
                <td colspan="3">{{ $datos_mat[0]->descripcion }}</td>
            </tr>
            <tbody>
            <tr>
                <th scope="row">Competencia</th>
                <td colspan="5">
                    {{ $datos_mat[0]->competencia_d }}
                    <a type="button" data-toggle="tooltip" title="Cargar competencia de {{ $datos_mat[0]->nombre }}"
                       href="{{ route('cargaCompetencia', $datos_mat[0]->id_materia) }}"
                       class="btn">
                        <i class="far fa-edit"></i>
                    </a>
                </td>
            </tr>
            <tr>
                <th scope="row">Referencias</th>
                <td colspan="5">
                    {{ $datos_mat[0]->fuentes_i }}
                    <a type="button" data-toggle="tooltip" title="Cargar Referencias de {{ $datos_mat[0]->nombre }}"
                       href="{{ route('cargaReferencia', $datos_mat[0]->id_materia) }}"
                       class="btn">
                        <i class="far fa-edit"></i>
                    </a>
                </td>
            </tr>
            <tr>
                <th scope="row">Temario</th>
                <td colspan="1">
                    <div style="padding-bottom: 10px;">
                        @if($datos_mat[0]->enlace == null)
                            <form action="{{ route('cargaPDF', $datos_mat[0]->id_materia) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="enlace">Cargar Temario (PDF):</label>
                                    <input type="file" name="enlace" id="enlace" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-info btn-icon-split">
                <span class="icon text-white-50">
                    <i class="far fa-edit"></i>
                </span>
                                    <span class="text">Cargar Temario</span>
                                </button>
                            </form>
                        @endif
                    </div>

                    <div>
                        @if($datos_mat[0]->enlace != null)
                            <a type="button" data-toggle="tooltip" title="Ver Temario"
                               href="{{ route('verPDF', $datos_mat[0]->id_materia) }}"
                               class="btn btn-info btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="far fa-eye"></i>
                                </span>
                                <span class="text">Ver Temario</span>
                            </a>
                            <div style="padding-bottom: 10px;">
                                <form action="{{ route('editaPDF', $datos_mat[0]->id_materia) }}" method="GET">
                                    @csrf
                                    <button type="submit" class="btn btn-info btn-icon-split" data-toggle="tooltip" title="Cambiar Temario">
                                        <span class="icon text-white-50">
                                            <i class="far fa-edit"></i>
                                        </span>
                                        <span class="text">Cambiar Temario</span>
                                    </button>
                                </form>
                            </div>

                        @endif
                    </div>
                </td>
                <td colspan="4" style="text-align: center">
                    <div>
                        @if(count($unidades) < $datos_mat[0]->unidades)
                            <a type="button" data-toggle="tooltip" title="Agregar Unidad"
                               href="{{ route('creaunidad', $datos_mat[0]->id_materia) }}"
                               class="btn btn-info btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="far fa-edit"></i>
                                </span>
                                <span class="text">Agregar Unidad</span>
                            </a>
                        @else
                            <p>Ha alcanzado el total de unidades correspondientes a la materia</p>
                        @endif
                        @if($datos_mat[0]->unidades == 0)
                            <p>La materia no cuenta con unidades, verifique la información de la materia</p>
                        @endif
                    </div>
                </td>
            </tr>
            </tbody>
        </table>
        <div class="accordion" id="accordionExample">
            @foreach($unidades as $key => $subtema)
                <div class="accordion-item">
                    <div class="card-header" id="heading{{$subtema[0]->id_unidad}}">
                        <h5 class="mb-0">
                            <button class="btn @if($unidad_abierta == $subtema[0]->id_unidad) show @endif" type="button" data-toggle="collapse"
                                    data-target="#collapse{{$subtema[0]->id_unidad}}" aria-expanded="true"
                                    aria-controls="collapse{{$subtema[0]->id_unidad}}">
                                Unidad {{$subtema[0]->numero}}: "{{$subtema[0]->nombre}}"
                            </button>
                            <a style="float:right;" data-toggle="tooltip" title="Modificar Unidad" type="button"
                               href="{{ route('plan-unidades.edit', $subtema[0]->id_unidad) }}"
                               class="btn">
                                <i class="far fa-edit"></i>
                            </a>
                            <form style="float:right;" action="{{ route('plan-unidades.destroy', $subtema[0]->id_unidad) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button style="float: right;" type="button" data-toggle="tooltip"
                                        title="Eliminar Unidad"
                                        class="btn"
                                        onclick="confirmDeletion(event)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </h5>
                    </div>
                    <div id="collapse{{$subtema[0]->id_unidad}}" class="accordion-collapse collapse @if($unidad_abierta == $subtema[0]->id_unidad) show @endif"
                         aria-labelledby="heading{{$subtema[0]->id_unidad}}"
                         data-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="card shadow mb-4">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Temas</th>
                                        <th></th>
                                        <th>
                                            <a type="button" href="{{ route('createSubtema', $subtema[0]->id_unidad) }}"
                                               class="btn btn-info btn-icon-split" style="float:right">
                                                <div data-toggle="tooltip" title="Agregar Subtema">
                                                    <span class="icon text-white-50">
                                                        <i class="fa fa-plus"></i>
                                                    </span>
                                                </div>
                                            </a>
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($subtema['unidades'] as $key => $tema)
                                        <tr>
                                            <td>{{$tema->descripcion}}</td>
                                            <td colspan="2">
                                                <a style="float: right; padding-right: 5px;" type="button"
                                                   data-toggle="tooltip"
                                                   title="Editar Subtema"
                                                   href="{{ route('plan-subtemas.edit', $tema->id_subtema) }}"
                                                   class="btn">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <form action="{{ route('plan-subtemas.destroy', $tema->id_subtema) }}"
                                                      method="POST" style="float: right;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button style="float: right;" type="submit" data-toggle="tooltip"
                                                            title="Eliminar Subtema"
                                                            class="btn"
                                                            onclick="confirmDeletion(event)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeletion(event) {
            event.preventDefault(); // Evita que el botón realice su acción predeterminada
            const form = event.target.closest('form'); // Obtiene el formulario más cercano
            const url = form.action; // Obtiene la URL del formulario

            Swal.fire({
                title: '¿Estás seguro?',
                text: "No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminarlo!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar el formulario existente
                    form.submit();
                }
            });
        }
    </script>
    @include('planeaciones.editar_datos.modificar_referencias')
    @include('planeaciones.editar_datos.modificar_competencia')
    @include("planeaciones.crear_datos.carga_pdf")
    @include("planeaciones.crear_datos.crear_unidad")
    @include("planeaciones.plan-subtemas.edit")
    @include("planeaciones.plan-subtemas.create")
    @include("planeaciones.plan-unidades.edit")
    @include("planeaciones.crear_datos.ver-pdf")
    @include("planeaciones.crear_datos.crear_subtema")
    @section('scripts')
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function ()
            {
                @if(session()->has('crear_unidad'))
                $('#modal_create_unidad').modal('show');
                @endif

                @if(session()->has('showTemarios'))
                $('#modal_temarios').modal('show');
                @endif

                @if(session()->has('showReferencias'))
                $('#modal_referencias').modal('show');
                @endif

                @if(session()->has('cargaPDF'))
                $('#modal_carga_pdf').modal('show');
                @endif

                @if(session()->has('verPDF'))
                $('#modal_ver_pdf').modal('show');
                @endif

                const urlParams = new URLSearchParams(window.location.search);
                const openAccordionId = urlParams.get('openAccordionId');

                if (openAccordionId) {
                    const collapseElement = document.getElementById('collapse' + openAccordionId);
                    if (collapseElement) {
                        const bootstrapCollapse = new bootstrap.Collapse(collapseElement, {
                            toggle: false
                        });
                        bootstrapCollapse.show();
                    }
                }

                document.querySelectorAll('.accordion button').forEach(function (button) {
                    button.addEventListener('click', function () {
                        const targetId = this.getAttribute('data-target').replace('#collapse', '');
                        const newUrl = new URL(window.location.href);
                        newUrl.searchParams.set('openAccordionId', targetId);
                        window.history.replaceState({}, '', newUrl);
                    });
                });
            });
    @endsection
@endsection
