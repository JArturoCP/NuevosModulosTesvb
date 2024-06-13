@extends('layouts.template')
@section('content')
<style type="text/css">
    .borde {
         border: 1px solid black;
    }
</style>

        @php
            $num_ses = 0;
            $num_pp = 0;
            $hrs_teo = 0;
            $hrs_practica = 0;
        @endphp

        <span class="badge badge-pill badge-primary" style="float: right;margin-top: -35px; background: #43a1d2;">
        <label>{{$vista_docente[0]->nombre}}</label>
        {{$vista_docente[0]->periodo}}
    </span>
    <div class="w3-card-4 " style="max-width: 100rem;">
        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color:white;font-size: 1.75rem;">PLANEACION DE {{$datos_materia_docente[0]->materia}}</h1>
        </header>
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible">
                <h4 class="alert-heading">Error al tratar de dar de alta una sesion!</h4>
                <p> Verifique que al menos un elemento de cada categoria sea seleccionado.</p>
            </div>
        @endif
        <div class="w3-container">
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th scope="col" colspan="2">Materia</th>
                        <td>{{$datos_materia_docente[0]->materia}}</td>
                        <th scope="col" colspan="2">Grupo</th>
                        <td>{{$datos_materia_docente[0]->grupo}} </td>
                    </tr>
                    <tbody>
                    <tr>
                        <th scope="row">Competencia</th>
                        <td colspan="5">{{$datos_materia_docente[0]->competencia_d}}</td>
                    </tr>
                    <tr>
                        @if(sizeof($fechas_no_laborales) >0)
                            <th scope="row">Número de Sesiones de la asignatura</th>
                            <td>{{count($fechas_no_laborales)}}</td>
                            <th scope="row">Fecha de Inicio de la primera sesión de clases</th>
                            <td> {{$fechas_no_laborales[0]}} </td>
                            <th scope="row">Fecha de Término de la última sesión de clases</th>
                            <td>{{$fechas_no_laborales[count($fechas_no_laborales) - 1]}}</td>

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
                    {{--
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
                    --}}


                    <table class="table table-bordered">

                        <tr>
                            <th colspan="9" class="borde" style="text-align: center;background-color: #D9D9D9">Analisis de Contexto.</th>
                        </tr>
                        <tbody>


                            <tr>
                                <th scope="row">Numero Estudiantes</th>
                                <td colspan="4">{{ $result ->total_alumnos }}</td>
                                <th scope="row">Hombres</th>
                                <td>{{ $result->estudiantes_hombres }}</td>
                                <th scope="row">Mujeres</th>
                                <td>{{ $result->estudiantes_mujeres }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Numero de Estudiantes en curso de repetición</th>
                                <td colspan="4" >{{ $result->estudiantes_repeticion }}</td>
                                <th scope="row">Numero de estudiantes en curso especial</th>
                                <td colspan="4" >{{ $result->estudiantes_especial }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Numero Estudiantes con Discapacidad</th>
                                <td colspan="4" >{{ $result->estudiantes_discapacidad }}</td>
                                <th scope="row">
                                    <div>
                                        <span>Tipo de Discapacidad</span>
                                        <div class="btn-group btn-group-sm mt-2" role="group">
                                            <button type="button" class="btn btn-success" title="Escribir" data-toggle="modal" data-target="#myModal">
                                                <i class="fas fa-clipboard"></i>
                                            </button>

                                            <button type="button" class="btn btn-warning" title="Editar" data-toggle="modal" data-target="#modalTipoDiscapacidad2">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </th>
                                <td colspan="4"></td>
                            </tr>
                        </tbody>
                    </table>

                    Z
    @include('vista_docente.modal_discapacidad')
    @include('vista_docente.modal_fechas_disp')
    @include('vista_docente.modal_sistema_evaluacion')
    @include('vista_docente.modal_fechas_eva')
    @include('vista_docente.modal_proyecto_practica')
    @include('vista_docente.modal_edit_fechas_eva')
@endsection
