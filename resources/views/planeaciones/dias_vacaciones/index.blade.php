@extends('layouts.template')

@section('template_title')
    Fechas Disponibles
@endsection

@section('content')
    <div class="w3-container">
        <div class="w3-card-4" style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <h1 style="color:white;font-size: 1.75rem;">Fechas Disponibles</h1>
            </header>
            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
            @endif
            <div class="w3-container">
                <div class="card-body">
                    <div class="container-fluid py-5">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item {{session("editVacaciones")||session("successVacaciones")?'active':''}}"
                                role="presentation">
                                <a class="nav-link " id="dias-vacaciones-tab" data-toggle="tab"
                                   href="#dias-vacaciones-pane" role="tab" aria-controls="dias-vacaciones-pane"
                                   aria-selected="true">Fechas de periodo vacacional</a>
                            </li>
                            <li class="nav-item {{session("editCalificacion")||session("successCalificacion")?'active':''}}"
                                role="presentation">
                                <a class="nav-link " id="calificacion-tab" data-toggle="tab" href="#calificacion-pane"
                                   role="tab" aria-controls="calificacion-pane" aria-selected="false">Fechas de pase
                                    calificación</a>
                            </li>
                            <li class="nav-item {{ session("editLaborales") || session("successLaborales") ? 'active' : '' }}"
                                role="presentation">
                                <a class="nav-link" id="laborales-tab" data-toggle="tab" href="#laborales-pane"
                                   role="tab" aria-controls="laborales-pane"
                                   aria-selected="false">Fechas días no laborales</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade {{session("editVacaciones")||session("successVacaciones")?'show active':''}}"
                                 id="dias-vacaciones-pane" role="tabpanel"
                                 aria-labelledby="dias-vacaciones-tab">
                                <div class="container px-4 py-5" id="hanging-icons">
                                    <div class="my-3 p-3 bg-body rounded shadow-sm" style="background-color: white">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Fecha de Inicio vacaciones</th>
                                                <th>Fecha de fin vacaciones</th>
                                                <th>Periodo</th>
                                                <th>Acciones</th>
                                                <th>
                                                    <button type="button"
                                                            data-toggle="modal"
                                                            data-target="#open_modal_vacaciones"
                                                            class="btn btn-success btn-rounded btn-icon">
                                                        <i class="fas fa-plus-circle"></i>
                                                    </button>
                                                    @if ($message = Session::get('success'))
                                                        <div class="alert alert-success">
                                                            <p>{{ $message }}</p>
                                                        </div>
                                                    @endif
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach ($planDiasVacaciones as $vacaciones)
                                                <tr>
                                                    <th>{{$loop->index+1}}</th>
                                                    <td>{{ $vacaciones->f_inicio }}</td>
                                                    <td>{{ $vacaciones->f_final }}</td>
                                                    <td>{{ $vacaciones->periodo->periodo}}</td>
                                                    <td>
                                                        <!-- Formulario Oculto para Eliminación -->
                                                        <form id="delete-form-{{ $vacaciones->id_vacaciones }}"
                                                              action="{{ route('dias_vacaciones.destroy', $vacaciones->id_vacaciones) }}"
                                                              method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>

                                                        <!-- Botón de Eliminación -->
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                onclick="confirmDeletion({{ $vacaciones->id_vacaciones }})"
                                                                style="margin-right: 10px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>

                                                        <!-- Botón de Edición -->
                                                        <a type="button"
                                                           href="#open_modal_editVacaciones{{ $vacaciones->id_vacaciones }}"
                                                           class="btn btn-success btn-sm"
                                                           data-toggle="modal"
                                                           data-id="{{ $vacaciones->id_vacaciones }}">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        @include("planeaciones.dias_vacaciones.edit")
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade {{session("editCalificacion")||session("successCalificacion")?'show active':''}}"
                                 id="calificacion-pane" role="tabpanel"
                                 aria-labelledby="calificacion-tab">
                                <div class="container px-4 py-5" id="hanging-icons">
                                    <div class="my-3 p-3 bg-body rounded shadow-sm" style="background-color: white">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Fecha de Inicio</th>
                                                <th>Fecha de fin</th>
                                                <th>Periodo</th>
                                                <th>Acciones</th>
                                                <th>
                                                    <button type="button"
                                                            data-toggle="modal"
                                                            data-target="#open_modal_calificacion"
                                                            class="btn btn-success btn-rounded btn-icon">
                                                        <i class="fas fa-plus-circle"></i>
                                                    </button>
                                                    @if ($message = Session::get('success'))
                                                        <div class="alert alert-success">
                                                            <p>{{ $message }}</p>
                                                        </div>
                                                    @endif
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach ($paseCal as $calificaciones)
                                                <tr>
                                                    <th>{{$loop->index+1}}</th>

                                                    <td>{{ $calificaciones->f_inicio}}</td>
                                                    <td>{{ $calificaciones->f_final }}</td>
                                                    <td>{{ $calificaciones->periodo->periodo}}</td>
                                                    <td>
                                                        <!-- Formulario Oculto para Eliminación -->
                                                        <form id="delete-form-{{ $calificaciones->id_pase }}"
                                                              action="{{ route('fecha_calificacion.destroy', $calificaciones->id_pase) }}"
                                                              method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>

                                                        <!-- Botón de Eliminación -->
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                onclick="confirmDeletion({{ $calificaciones->id_pase }})"
                                                                style="margin-right: 10px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>

                                                        <!-- Botón de Edición -->
                                                        <a type="button"
                                                           href="#open_modal_editCalificaciones{{ $calificaciones->id_pase }}"
                                                           class="btn btn-success btn-sm"
                                                           data-toggle="modal"
                                                           data-id="{{ $calificaciones->id_pase }}">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        @include("planeaciones.pase_cal.edit")
                                                    </td>

                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ session("editLaborales") || session("successLaborales") ? 'show active' : '' }}"
                                 id="laborales-pane" role="tabpanel" aria-labelledby="laborales-tab">
                                <div class="container px-4 py-5" id="hanging-icons">
                                    <div class="my-3 p-3 bg-body rounded shadow-sm" style="background-color: white">
                                        <table class="table">
                                            <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Fecha no Laboral</th>
                                                <th>Periodo</th>
                                                <th>Acciones</th>
                                                <th>
                                                    <button type="button"
                                                            data-toggle="modal"
                                                            data-target="#open_modal_laborale"
                                                            class="btn btn-success btn-rounded btn-icon">
                                                        <i class="fas fa-plus-circle"></i>
                                                    </button>
                                                    @if ($message = Session::get('success'))
                                                        <div class="alert alert-success">
                                                            <p>{{ $message }}</p>
                                                        </div>
                                                    @endif
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach ($planDiasNoLaborales as $planDiasNoLaborale)
                                                <tr>
                                                    <th>{{$loop->index+1}}</th>
                                                    <td>{{ $planDiasNoLaborale->fecha }}</td>
                                                    <td>{{ $planDiasNoLaborale->periodo->periodo}}</td>
                                                    <td>
                                                        <!-- Formulario Oculto para Eliminación -->
                                                        <form id="delete-form-{{ $planDiasNoLaborale->id_fecha }}"
                                                              action="{{ route('plan-dias-no-laborale.destroy', $planDiasNoLaborale->id_fecha) }}"
                                                              method="POST" style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>

                                                        <!-- Botón de Eliminación -->
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                onclick="confirmDeletion({{ $planDiasNoLaborale->id_fecha }})"
                                                                style="margin-right: 10px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>

                                                        <!-- Botón de Edición -->
                                                        <a type="button"
                                                           href="#open_modal_editDiasnoLaborales{{ $planDiasNoLaborale->id_fecha }}"
                                                           class="btn btn-success btn-sm"
                                                           data-toggle="modal"
                                                           data-id="{{ $planDiasNoLaborale->id_fecha }}">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        @include("planeaciones.plan-dias-no-laborale.edit")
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
            </div>
        </div>
    </div>
    @include("planeaciones.dias_vacaciones.create")
    @include("planeaciones.pase_cal.create")
    @include("planeaciones.plan-dias-no-laborale.create")
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeletion(id) {
            const form = document.getElementById(`delete-form-${id}`);

            if (!form) {
                console.error(`No se encontró el formulario con id delete-form-${id}`);
                return;
            }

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
                    form.submit(); // Envía el formulario
                }
            });
        }
    </script>
@endsection
