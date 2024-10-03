@extends('layouts.template')
@section('template_title')
    Reticulas
@endsection
@section('content')
    <div class="w3-container">
        <div class="w3-card-4" style="width:100%;">
            <header class="w3-container" style="background-color: #1a386a">
                <h1 style="color:white;font-size: 1.75rem;">Asignaturas Disponibles</h1>
            </header>

            <div class="w3-container">
                <div class="card-body">
                    <div class="container-fluid py-5">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            @foreach($materias as $key=>$materia)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="{{$key}}-tabs" href="#{{$key}}btn"
                                            data-toggle="tab" data-bs-target="#{{$key}}" type="button"
                                            role="tab" aria-controls="{{$key}}"
                                            aria-selected="false"
                                            data-toggle="tooltip" title="Semestre  {{$key}}  ">
                                        {{$key}}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        <div class="tab-content">
                            @foreach($materias as $key=>$materia)
                                <div class="tab-pane" id="{{$key}}btn" role="tabpanel"
                                     aria-labelledby="{{$key}}-tab">
                                    <div class="container px-4 py-5" id="hanging-icons">
                                        <div class="my-3 p-3 bg-body rounded shadow-sm"
                                             style="background-color: white">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Materia</th>
                                                    <th scope="col">Grupo</th>
                                                    <th scope="col">Acciones</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($materia as $mat)
                                                    <tr>
                                                        <td>{{ $mat->nombre }}</td>
                                                        <td>{{ $mat->descripcion }}</td>
                                                        <td>
                                                            <a class="btn"
                                                               href="{{url('plan-temarios',$mat->id_materia)}}"
                                                               data-toggle="tooltip"
                                                               title="Gestionar Planeaciòn de {{ $mat->nombre }} ">
                                                                <i class="fas fa-external-link-alt">Plan de Estudios</i>
                                                            </a>
                                                        </td>
                                                        <td>
                                                                <div style="padding: 20px; text-align: center;">
                                                                    <a type="button" target="_blank" data-toggle="tooltip"
                                                                       title="Ver Planeacion para Revisión"
                                                                       href="{{route('downloadPdf',[$datos_materia_docente[0]->id_temario, $datos_materia_docente[0]->grupo])}}"
                                                                       class="btn btn-info btn-icon-split">
                                                                        <span class="text">Ver Planeación</span>
                                                                    </a>
                                                                </div>

                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('planeaciones.reticulas.cargar_datos')
@endsection
