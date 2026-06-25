@extends('layouts.template')

@section('template_title')
    Fechas Disponibles
@endsection

@section('content')
    @php
        /*
         * Determinar pestaña activa.
         */
        $tabActivo = 'vacaciones';

        if (session('editCalificacion') || session('successCalificacion')) {
            $tabActivo = 'calificacion';
        } elseif (session('editLaborales') || session('successLaborales')) {
            $tabActivo = 'laborales';
        } elseif (session('editVacaciones') || session('success') || session('successVacaciones')) {
            $tabActivo = 'vacaciones';
        }

        /*
         * Ordenar registros por periodo del más actual al más viejo.
         */
        $planDiasVacacionesOrdenados = collect($planDiasVacaciones)
            ->sortByDesc(function ($item) {
                return $item->periodo->fecha_inicio ?? '';
            })
            ->values();

        $paseCalOrdenados = collect($paseCal)
            ->sortByDesc(function ($item) {
                return $item->periodo->fecha_inicio ?? '';
            })
            ->values();

        $planDiasNoLaboralesOrdenados = collect($planDiasNoLaborales)
            ->sortByDesc(function ($item) {
                return $item->periodo->fecha_inicio ?? '';
            })
            ->values();
    @endphp

    <div class="w3-container">
        <div class="w3-card-4" style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <h1 style="color:white;font-size: 1.75rem;">Fechas Disponibles</h1>
            </header>

            <div class="w3-container">
                <div class="card-body">
                    <div class="container-fluid py-5">

                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ $tabActivo === 'vacaciones' ? 'active show' : '' }}"
                                   id="dias-vacaciones-tab"
                                   data-toggle="tab"
                                   href="#dias-vacaciones-pane"
                                   role="tab"
                                   aria-controls="dias-vacaciones-pane"
                                   aria-selected="{{ $tabActivo === 'vacaciones' ? 'true' : 'false' }}">
                                    Fechas de periodo vacacional
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $tabActivo === 'calificacion' ? 'active show' : '' }}"
                                   id="calificacion-tab"
                                   data-toggle="tab"
                                   href="#calificacion-pane"
                                   role="tab"
                                   aria-controls="calificacion-pane"
                                   aria-selected="{{ $tabActivo === 'calificacion' ? 'true' : 'false' }}">
                                    Fechas de pase calificación
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $tabActivo === 'laborales' ? 'active show' : '' }}"
                                   id="laborales-tab"
                                   data-toggle="tab"
                                   href="#laborales-pane"
                                   role="tab"
                                   aria-controls="laborales-pane"
                                   aria-selected="{{ $tabActivo === 'laborales' ? 'true' : 'false' }}">
                                    Fechas días no laborales
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">

                            {{-- Panel de fechas de vacaciones --}}
                            <div class="tab-pane fade {{ $tabActivo === 'vacaciones' ? 'show active' : '' }}"
                                 id="dias-vacaciones-pane"
                                 role="tabpanel"
                                 aria-labelledby="dias-vacaciones-tab">

                                <div class="container px-4 py-5" id="hanging-icons">
                                    @if($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif

                                    @if($message = Session::get('successVacaciones'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif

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
                                                </th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @forelse ($planDiasVacacionesOrdenados as $vacaciones)
                                                <tr>
                                                    <th>{{ $loop->index + 1 }}</th>
                                                    <td>{{ $vacaciones->f_inicio }}</td>
                                                    <td>{{ $vacaciones->f_final }}</td>
                                                    <td>{{ $vacaciones->periodo->periodo ?? 'Sin periodo' }}</td>
                                                    <td>
                                                        <form id="delete-form-vacaciones-{{ $vacaciones->id_vacaciones }}"
                                                              action="{{ route('dias_vacaciones.destroy', $vacaciones->id_vacaciones) }}"
                                                              method="POST"
                                                              style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>

                                                        <button type="button"
                                                                class="btn btn-danger btn-sm"
                                                                onclick="confirmDeletion('vacaciones-{{ $vacaciones->id_vacaciones }}')"
                                                                style="margin-right: 10px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>

                                                        <a href="#open_modal_editVacaciones{{ $vacaciones->id_vacaciones }}"
                                                           class="btn btn-success btn-sm"
                                                           data-toggle="modal">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        @include("planeaciones.dias_vacaciones.edit", ['id' => $vacaciones->id_vacaciones])
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">
                                                        No hay fechas de vacaciones registradas.
                                                    </td>
                                                </tr>
                                            @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- Panel de fechas de calificación --}}
                            <div class="tab-pane fade {{ $tabActivo === 'calificacion' ? 'show active' : '' }}"
                                 id="calificacion-pane"
                                 role="tabpanel"
                                 aria-labelledby="calificacion-tab">

                                <div class="container px-4 py-5" id="hanging-icons">
                                    @if($message = Session::get('successCalificacion'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif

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
                                                </th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @forelse ($paseCalOrdenados as $calificaciones)
                                                <tr>
                                                    <th>{{ $loop->index + 1 }}</th>
                                                    <td>{{ $calificaciones->f_inicio }}</td>
                                                    <td>{{ $calificaciones->f_final }}</td>
                                                    <td>{{ $calificaciones->periodo->periodo ?? 'Sin periodo' }}</td>
                                                    <td>
                                                        <form id="delete-form-calificacion-{{ $calificaciones->id_pase }}"
                                                              action="{{ route('fecha_calificacion.destroy', $calificaciones->id_pase) }}"
                                                              method="POST"
                                                              style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>

                                                        <button type="button"
                                                                class="btn btn-danger btn-sm"
                                                                onclick="confirmDeletion('calificacion-{{ $calificaciones->id_pase }}')"
                                                                style="margin-right: 10px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>

                                                        <a href="#open_modal_editCalificaciones{{ $calificaciones->id_pase }}"
                                                           class="btn btn-success btn-sm"
                                                           data-toggle="modal">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        @include("planeaciones.pase_cal.edit", ['id' => $calificaciones->id_pase])
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">
                                                        No hay fechas de pase de calificación registradas.
                                                    </td>
                                                </tr>
                                            @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- Panel de fechas no laborales --}}
                            <div class="tab-pane fade {{ $tabActivo === 'laborales' ? 'show active' : '' }}"
                                 id="laborales-pane"
                                 role="tabpanel"
                                 aria-labelledby="laborales-tab">

                                <div class="container px-4 py-5" id="hanging-icons">
                                    @if($message = Session::get('successLaborales'))
                                        <div class="alert alert-success">
                                            <p>{{ $message }}</p>
                                        </div>
                                    @endif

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
                                                            id="btnAbrirModalDiasNoLaborales"
                                                            data-toggle="modal"
                                                            data-target="#open_modal_add_e"
                                                            class="btn btn-success btn-rounded btn-icon">
                                                        <i class="fas fa-plus-circle"></i>
                                                    </button>
                                                </th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @forelse ($planDiasNoLaboralesOrdenados as $planDiasNoLaborale)
                                                <tr>
                                                    <th>{{ $loop->index + 1 }}</th>
                                                    <td>{{ $planDiasNoLaborale->fecha }}</td>
                                                    <td>{{ $planDiasNoLaborale->periodo->periodo ?? 'Sin periodo' }}</td>
                                                    <td>
                                                        <form id="delete-form-laborales-{{ $planDiasNoLaborale->id_fecha }}"
                                                              action="{{ route('plan-dias-no-laborale.destroy', $planDiasNoLaborale->id_fecha) }}"
                                                              method="POST"
                                                              style="display: none;">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>

                                                        <button type="button"
                                                                class="btn btn-danger btn-sm"
                                                                onclick="confirmDeletion('laborales-{{ $planDiasNoLaborale->id_fecha }}')"
                                                                style="margin-right: 10px;">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>

                                                        <a href="#open_modal_editDiasnoLaborales{{ $planDiasNoLaborale->id_fecha }}"
                                                           class="btn btn-success btn-sm"
                                                           data-toggle="modal">
                                                            <i class="far fa-edit"></i>
                                                        </a>

                                                        @include("planeaciones.plan-dias-no-laborale.edit", ['id' => $planDiasNoLaborale->id_fecha])
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">
                                                        No hay días no laborales registrados.
                                                    </td>
                                                </tr>
                                            @endforelse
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
                    setTimeout(() => form.submit(), 100);
                }
            });
        }

        $(document).ready(function () {
            $('#btnAbrirModalDiasNoLaborales').on('click', function () {
                const modal = $('#open_modal_add_e');

                if (modal.length === 0) {
                    alert('No se encontró el modal open_modal_add_e. Revisa que se esté incluyendo planeaciones.plan-dias-no-laborale.create.');
                    return;
                }

                modal.modal('show');
            });
        });
    </script>
@endsection
