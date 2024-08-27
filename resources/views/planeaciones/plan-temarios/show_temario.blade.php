@extends('layouts.template')
@section('template_title')
    Temario
@endsection
@php
    $id = session()->get("id");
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
                <td colspan="3"> {{ $datos_mat[0]->descripcion }}</td>
            </tr>
            <tbody>
            <tr>
                <th scope="row">Competencia</th>
                <td colspan="5">{{ $datos_mat[0]->competencia_d }}
                    <a type="button" data-toggle="tooltip" title="Cargar competencia de  {{ $datos_mat[0]->nombre }}"
                       href="{{ route('cargaCompetencia', $datos_mat[0]->id_materia) }}"
                       class="btn">
                        <span>
                            <i class="far fa-edit"></i>
                        </span>
                    </a>
                </td>
            </tr>
            <tr>
                <th scope="row">Referencias</th>
                <td colspan="5">
                    {{ $datos_mat[0]->fuentes_i }}
                    <a type="button" data-toggle="tooltip" title="Cargar Referencias de  {{ $datos_mat[0]->nombre }}"
                       href="{{ route('cargaReferencia', $datos_mat[0]->id_materia) }}"
                       class="btn">
                        <span>
                            <i class="far fa-edit"></i>
                        </span>
                    </a>
                </td>
            </tr>
            <tr>
                <th scope="row"> Temario</th>
                <td colspan="1">
                    <div style="padding-bottom: 10px;">
                        @if($datos_mat[0]->enlace == null)
                            <a type="button" data-toggle="tooltip" title="Agregar Temario"
                               href="{{ route('cargaPDF', $datos_mat[0]->id_materia) }}"
                               class="btn btn-info btn-icon-split">
                                <span class="icon text-white-50">
                                    <i class="far fa-edit"></i>
                                </span>
                                <span class="text">Cargar Temario </span>
                            </a>
                        @endif
                    </div>
                    <div>
                        @if($datos_mat[0]->enlace != null)
                            <a type="button" data-toggle="tooltip" title="ver Temario"
                               href="{{ route('verPDF', $datos_mat[0]->id_materia) }}"
                               class="btn btn-info btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="far fa-edit"></i>
                            </span>
                                <span class="text">ver Temario</span>
                            </a>
                            <a type="button" data-toggle="tooltip" title="ver Temario"
                               href="{{ route('editaPDF', $datos_mat[0]->id_materia) }}"
                               class="btn btn-info btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="far fa-edit"></i>
                            </span>
                                <span class="text">Cambiar Temario</span>
                            </a>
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
                            @if($datos_mat[0]->unidades == count($unidades))
                                <p>
                                    Ha alcanzado el total de unidades correspondientes a la materia
                                </p>
                            @endif
                        @else
                            <p>
                                Ha alcanzado el total de unidades correspondientes a la materia
                            </p>
                        @endif
                        @if($datos_mat[0]->unidades == 0)
                            <p>La materia no cuenta con unidades, verifique la informacion de la materia</p>
                        @endif
                    </div>
                </td>
            </tr>
            </tbody>
        </table>
        <div class="accordion" id="accordionExample" class="nav-link collapsed">
            @foreach($unidades as $key=>$subtema)
                <div class="accordion-item">
                    <div class="card-header" id="headingOne">
                        <h5 class="mb-0">
                            <button class="btn" type="button" data-toggle="collapse"
                                    data-target="#collapse{{$subtema[0]->id_unidad}}" aria-expanded="true"
                                    aria-controls="collapseOne">
                                Unidad {{$subtema[0]->numero}}: "{{$subtema[0]->nombre}}"
                            </button>

                            <a style="float:right;" data-toggle="tooltip" title="Modificar Unidad" type="button"
                               href="{{ route('plan-unidades.edit',$subtema[0]->id_unidad) }}"
                               class="btn">
                                <i class="far fa-edit"></i>
                            </a>
                            <form style="float:right;"
                                  action="{{ route('plan-unidades.destroy',$subtema[0]->id_unidad) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button style="float: right;" type="submit" data-toggle="tooltip"
                                        title="Eliminar Tema"
                                        class="btn"
                                        onclick="return confirm('desea elimniarlo?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </h5>
                    </div>
                    <div id="collapse{{$subtema[0]->id_unidad}}" class="accordion-collapse collapse"
                         aria-labelledby="headingOne"
                         data-parent="#accordionExample">
                        <div class="accordion-body">
                            <div class="card shadow mb-4">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Temas</th>
                                        <th></th>

                                        <th>
                                            <a type="button" href="{{route('createSubtema', $subtema[0]->id_unidad)}}"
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
                                                   href="{{ route('plan-subtemas.edit',$tema->id_subtema) }}"
                                                   class="btn">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <form
                                                    action="{{ route('plan-subtemas.destroy',$tema->id_subtema) }}"
                                                    method="POST" style="float: right;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button style="float: right;" type="submit" data-toggle="tooltip"
                                                            title="Eliminar Subtema"
                                                            class="btn"
                                                            onclick="return confirm('¿desea eliminar {{$tema->descripcion}}?')">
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
    @include('planeaciones.editar_datos.modificar_referencias')
    @include('planeaciones.editar_datos.modificar_competencia')
    @include("planeaciones.crear_datos.carga_pdf")
    @include("planeaciones.crear_datos.crear_unidad")
    @include("planeaciones.plan-subtemas.edit")
    @include("planeaciones.plan-subtemas.create")
    @include("planeaciones.plan-unidades.edit")
    @include("planeaciones.crear_datos.ver-pdf")
    @include("planeaciones.crear_datos.crear_subtema")
    {{--@include("plan-unidades.create")--}}
    <script type="text/javascript">
    </script>
@endsection
