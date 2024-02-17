@extends('layouts.template')

@section('template_title')
    Asignación de Informes
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <meta charset="utf-8">
    <style>
        .card-header {
            background-color: #007bff;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <ul class="nav nav-pills">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="pill" href="#tabInformes">Informes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="pill" href="#tabInformesAsignados">Informes Asignados</a>
        </li>
    </ul>

    <div class="tab-content">
        <div id="tabInformes" class="tab-pane fade show active">
            <div class="row pb-3 justify-content-center">
                <div class="col-md-6">
                    <form action="{{ route('investigacion.asignacion-evaluaciones.index') }}" method="get" id="searchForm">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" placeholder="Buscar informe" name="search" id="searchInput" value="{{ request('search') }}">
                            <button class="btn btn-outline-info" type="submit">Buscar</button>
                            <button class="btn btn-outline-info" type="button" onclick="clearSearch()">Restablecer</button>
                        </div>
                    </form>

                    <script>
                        function clearSearch() {
                            document.getElementById('searchInput').value = '';
                            document.getElementById('searchForm').submit();
                        }
                    </script>
                </div>
            </div>
            @if (count($informesSinAsignar) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes sin asignar
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Título</th>
                            <th>Investigador del Protocolo</th>
                            <th>Tipo de Informe</th>
                            <th>Asigna un Investigador del Comité</th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesSinAsignar as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->name }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>
                                    <form action="{{ route('investigacion.asignacion-evaluaciones.store') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="id_informe" value="{{ $informe->id_informe }}">
                                        <div class="form-group">
                                            <select class="form-control @error('id_comite') is-invalid @enderror" id="id_comite" name="id_comite">
                                                <option selected disabled>Seleccione un Investigador</option>
                                                @foreach($comites as $comite)
                                                    <option value="{{ $comite->id_comite }}" {{ old('id_comite') == $comite->id_comite ? 'selected' : '' }}>
                                                        {{ $comite->investigador->user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Asignar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>


        <div id="tabInformesAsignados" class="tab-pane container fade">
            @if (count($informesAsignados) == 0)
                <div class="card col-12 mb-4 py-3 border-bottom-primary">
                    <div class="card-body text-center">
                        No hay informes asignados
                    </div>
                </div>
            @else
                <div class="row pt-5 justify-content-center">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Título</th>
                            <th>Investigador del Protocolo</th>
                            <th>Tipo de Informe</th>
                            <th>Período de Inicio</th>
                            <th>Periodo Fin</th>
                            <th>Investigador del Comité</th>
                            <th></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>

                        @foreach($informesAsignados as $informe)
                            <tr>
                                <td>{{ $informe->protocolo->titulo }}</td>
                                <td>{{ $informe->protocolo->investigadorResponsable->user->name }}</td>
                                <td>{{ $informe->tipoInforme->descripcion }}</td>
                                <td>{{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</td>
                                <td>{{ $investigadorAsignado[$loop->index]->comite->investigador->user->name ?? 'Sin datos registrados' }}</td>
                                <td>
                                    <button class="btn btn-secondary" data-toggle="modal" data-target="#modalDetalle{{ $loop->index }}" title="Ver detalles"><i class="fas fa-user-cog"></i></button>
                                </td>
                                <td>
                                    <a class="btn-sm btn-success" title="Seguimientos" href="{{url("seguimiento-protocolo",$informe->protocolo->id_protocolo)}}">
                                        Evaluar Informe
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        @foreach($informesAsignados as $index => $informe)
            <div class="modal fade" id="modalDetalle{{ $index }}" tabindex="-1" role="dialog" aria-labelledby="modalDetalleTitle{{ $index }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalDetalleTitle{{ $index }}">{{ $informe->protocolo->titulo }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p><b>Investigador Encargado del Comité:</b> {{ $investigadorAsignado[$index]->comite->investigador->user->name ?? 'Sin datos registrados' }}</p>
                            <p><b>Tipo de Informe:</b> {{ $informe->tipoInforme->descripcion }}</p>
                            <p><b>Período de Inicio:</b> {{ ucwords($informe->periodo_inicio->formatLocalized('%A %d %B %Y')) }}</p>
                            <p><b>Período de Fin:</b> {{ ucwords($informe->periodo_fin->formatLocalized('%A %d %B %Y')) }}</p>
                            <b>Fecha de Elaboración:</b>
                            <p>{{ ucfirst(\Carbon\Carbon::parse($informe->fecha_elaboracion)->formatLocalized('%A %d %B %Y')) }}</p>
                            <p><b>Investigador Encargado del Protocolo:</b>{{ $informe->protocolo->investigadorResponsable->user->name }} </p>
                            {{--<p><b>Investigador Estudiante:</b> {{ $informe->protocolo->investigadorestudiante->user->name }}</p>--}}
                            <p><b>Observaciones:</b> {{ $informe->observaciones }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
