@extends('layouts.template')

@section('template_title')
    Plan dias no laborales
@endsection

@section('content')
    @php
        /*
         * Ordenar días no laborables por periodo del más actual al más viejo.
         * Se usa fecha_inicio del periodo relacionado.
         */
        $planDiasNoLaboralesOrdenados = collect($planDiasNoLaborales)
            ->sortByDesc(function ($item) {
                return $item->periodo->fecha_inicio ?? '';
            })
            ->values();
    @endphp

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">

                <div class="card border-left-primary">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span id="card_title">
                                {{ __('Dias no Laborales') }}
                            </span>

                            <button type="button"
                                    id="btnAbrirModalDiasNoLaborales"
                                    data-toggle="modal"
                                    data-target="#open_modal_add_e"
                                    class="btn btn-success btn-rounded btn-icon">
                                <i class="fas fa-plus-circle"></i>
                            </button>
                        </div>
                    </div>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    @if ($message = Session::get('successNoLaboral'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Revisa la información capturada.</strong>
                            <ul style="margin-bottom: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="thead">
                                <tr>
                                    <th>#</th>
                                    <th>Fecha no Laboral</th>
                                    <th>Periodo</th>
                                    <th>Acciones</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse ($planDiasNoLaboralesOrdenados as $planDiasNoLaborale)
                                    <tr>
                                        <th>{{ $loop->index + 1 }}</th>

                                        <td>{{ $planDiasNoLaborale->fecha }}</td>

                                        <td>
                                            {{ $planDiasNoLaborale->periodo->periodo ?? 'Sin periodo' }}
                                        </td>

                                        <td>
                                            <form action="{{ route('plan-dias-no-laborale.destroy', $planDiasNoLaborale->id_fecha) }}"
                                                  method="POST"
                                                  style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que desea eliminar este día no laboral?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>

                                            <a href="{{ route('plan-dias-no-laborale.edit', $planDiasNoLaborale->id_fecha) }}"
                                               class="btn btn-sm btn-success"
                                               style="display:inline-block;">
                                                <i class="far fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">
                                            No hay días no laborables registrados.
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

    @include("planeaciones.plan-dias-no-laborale.create")
    @include("planeaciones.plan-dias-no-laborale.edit")

    <script>
        $(document).ready(function () {
            $('#btnAbrirModalDiasNoLaborales').on('click', function () {
                const modal = $('#open_modal_add_e');

                if (modal.length === 0) {
                    alert('No se encontró el modal open_modal_add_e. Revisa que el archivo create.blade.php tenga ese mismo id.');
                    return;
                }

                modal.modal('show');
            });
        });
    </script>
@endsection
