@extends('layouts.template')
@section('content')
    <span class="badge badge-pill badge-primary"
          style="float: right;margin-top: -35px; background: #43a1d2;"> <label>{{$vista_docente[0]->nombre}}  </label> {{$vista_docente[0]->periodo}} </span>
    <div class="w3-card-4 " style="max-width: 1000rem;">
        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color:white;font-size: 1.75rem;">Asignaturas del Programas De Estudio</h1>
        </header>
        <div class="w3-container">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th scope="col">Materias</th>
                        <th scope="col">Grupo</th>
                        <th scope="col">Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($materias_docente as $materias)
                        <tr>
                            <td>{{$materias->materia}}
                            </td>
                            <td>{{$materias->grupo}}</td>
                            <td>
                                <a type="button" data-toggle="tooltip"
                                   title="Gestionar Planeación de {{$materias->materia}} "
                                  {{-- href="{{url("get_temario",$materias['id_temario']).'/?grupo='.$materias->grupo}}">--}}
                                    href="{{url("get_temario", [$materias->id_temario, $materias->grupo])}}">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection


