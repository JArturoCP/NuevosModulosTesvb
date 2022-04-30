    @extends('layouts.template')
@section('content')
    <span class="badge badge-pill badge-primary" style="float: right;margin-top: -35px; background: #43a1d2;">
        <label>{{$vista_docente[0]->nombre}}</label>
        {{$vista_docente[0]->periodo}}
    </span>
    <div class="w3-card-4 " style="max-width: 1000rem;">
        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color:white;font-size: 1.75rem;">PLANEACION DE {{$datos_materia_docente[0]->materia}}</h1>
        </header>
        <div class="w3-container">
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th scope="col">Materia</th>
                        <td>{{$datos_materia_docente[0]->materia}}</td>
                        <th scope="col">Semestre</th>
                        <td>{{$datos_materia_docente[0]->descripcion}}</td>
                        <th scope="col">Grupo</th>
                        <td>{{$datos_materia_docente[0]->grupo}} </td>
                    </tr>
                    <tbody>
                    <tr>
                        <th scope="row">Competencia</th>
                        <td colspan="5">{{$datos_materia_docente[0]->competencia_d}}
                        </td>
                    </tr>
                    <tr>
                        @if(sizeof($fechas_no_laborales) >0)
                        <th scope="row">Fecha de Inicio de la primera sesión de clases</th>
                        <td> {{$fechas_no_laborales[0]}} </td>
                        <th scope="row">Fecha de Término de la última sesión de clases</th>
                        <td>{{$fechas_no_laborales[34]}}</td>
                        <th scope="row">Número de Sesiones de la asignatura</th>
                        <td>{{count($fechas_no_laborales)}}</td>
                        @endif
                    </tr>
                    <tr>
                        <th scope="row" colspan="6">Referencias</th>
                    </tr>
                    <tr>
                        <td colspan="6">{{$datos_materia_docente[0]->fuentes_i}}

                        </td>
                    </tr>
                    </tbody>
                </table>
                <div>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th scope="col" style="text-align: center">Fecha Laboral Disponible</th>
                            <th scope="col">Acciones</th>
                        </tr>
                        </thead>
                        @foreach($fechas_no_laborales as $fecha_no_laboral)
                            <tbody>
                            <tr>
                                <td style="text-align: center">{{$fecha_no_laboral}}</td>
                                <td>
                                    <a type="button" data-toggle="tooltip"
                                       title="Agrega Subtemas para el dia {{$fecha_no_laboral}}"
                                       href="{{route('planeacion.edit',$datos_materia_docente[0]->id_temario) }}"
                                       class="btn">
                                        <i class="fas fa-book-open"></i>
                                    </a>
                                </td>
                            </tr>
                            </tbody>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('vista_docente.modal_fechas_disp')
@endsection
