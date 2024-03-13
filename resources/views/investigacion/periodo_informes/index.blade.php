@extends('layouts.template')

@section('template_title')
    Informes Trimestrales
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
@endsection

@section('content')
        <div class="col-sm-12 col-md-12 text-right mb-2">
            <a type="button" data-toggle="modal" data-target="#modalperiodo" class="btn btn-primary btn-rounded btn-icon">
                <i class="fas fa-plus-circle"></i> Agregar
            </a>
        </div>
        @include('investigacion.periodo_informes.create')
        <div class="col">
            <div class="card mt-5">
                <h4 class="ml-5">Periodos de informes</h4>
                <div class="table-responsive">
                    @if($inv_periodo_envio_inf->isEmpty())
                        <div class="alert alert-info mt-2">
                            <span> No hay periodos registrados </span>
                        </div>
                    @else
                        <table id="tabla-metas" class="table table-striped hover" style="width: 100%">
                            <thead>
                            <tr>
                                <th class="text-center align-middle" style="max-width: 3%; min-width: 3%;">#</th>
                                <th class="text-center align-middle" style="max-width: 5%; min-width: 5%;">Fecha de inicio</th>
                                <th class="text-center align-middle" style="max-width: 8%; min-width: 8%;">Fecha de término</th>
                                <th class="text-center align-middle" style="max-width: 40%; min-width: 40%;">Observación</th>
                                <th class="text-center align-middle" style="max-width: 8%; min-width: 8%;">Acciones</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($inv_periodo_envio_inf as $inv_periodo)
                                <tr>
                                    <td class="text-center">{{$loop->iteration}}</td>
                                    <td class="text-center">{{$inv_periodo->fecha_inicio->format('d-m-Y')}}</td>
                                    <td class="text-center">{{$inv_periodo->fecha_fin->format('d-m-Y')}}</td>
                                    <td class="text-center">{{$inv_periodo->observacion}}</td>
                                    <td class="text-center">
                                        <div class="row justify-content-center">
                                            <div class="m-2">
                                                <button type="button" data-toggle="modal"
                                                        data-target="#modal-edit-periodo{{$inv_periodo->id_periodo_envio_inf}}"
                                                        data-placement="bottom" title="Editar" type="button"
                                                        class="btn btn-sm btn-success">
                                                    <i class="far fa-edit"></i>
                                                </button>
                                                @include('investigacion.periodo_informes.edit')
                                            </div>
                                            <div class="m-2">
                                                <form
                                                    action="{{ route('periodos-informes.destroy', $inv_periodo->id_periodo_envio_inf) }}"
                                                    method="POST" class="eliminar-periodo">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i
                                                            class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>

        {{--Any() Verifica si al menos una de las variables está presente en la solicitud, en este caso verifica todas--}}
        @if($errors->any() && old('mode'))
            @push('scripts')
                <script type="text/javascript">
                    new bootstrap.Modal(document.getElementById('modalperiodo')).show();
                </script>
            @endpush
        @elseif($errors->any() && old('id_periodo_envio_inf'))
            @push('scripts')
                <script type="text/javascript">
                    new bootstrap.Modal(document.getElementById('modal-edit-periodo{{ old('id_periodo_envio_inf') }}')).show();
                </script>
            @endpush
        @endif
@endsection
