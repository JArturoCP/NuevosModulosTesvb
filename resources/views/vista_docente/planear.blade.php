@extends('layouts.template')
@section('content')
<<<<<<< HEAD
    <span class="badge badge-pill badge-primary"
          style="float: right; margin-top: -35px; background: #43a1d2;">
        <label>{{$vista_docente[0]->nombre}}</label> {{$vista_docente[0]->periodo}}
    </span>
    <div class="w3-card-4" style="max-width: 1000rem;">
=======
    @if(isset($vista_docente) && count($vista_docente) > 0)
        <span class="badge badge-pill badge-primary"
              style="float: right;margin-top: -35px; background: #43a1d2;">
            <label>{{ $vista_docente[0]->nombre }}</label> {{ $vista_docente[0]->periodo }}
        </span>
    @endif
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/vista_docentes">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">Página Actual</li>
        </ol>
    </nav>
    <div class="w3-card-4 " style="max-width: 1000rem;">
>>>>>>> 9e9792f31482d7698ee34f388d96dcce3f3939da
        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color: white; font-size: 1.75rem;">Asignaturas del Programas De Estudio</h1>
        </header>
        <div class="w3-container">
            <nav aria-label="breadcrumb" style="margin-top: 20px;">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/vista_docentes">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Página Actual</li>
                </ol>
            </nav>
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
                            <td>{{$materias->materia}}</td>
                            <td>{{$materias->grupo}}</td>
                            <td>
                                <a type="button" data-toggle="tooltip"
                                   title="Gestionar Planeación de {{$materias->materia}}"
                                   href="{{url('get_temario', [$materias->id_temario, $materias->grupo])}}">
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
    <style>
        .breadcrumb {
            background-color: #f5f5f5;
            padding: 8px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: ">";
            margin: 0 5px;
        }

        .breadcrumb-item a {
            color: #0275d8;
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: #333;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        .w3-container {
            padding: 16px;
        }

        .badge {
            font-size: 1rem;
            padding: 10px;
        }
    </style>
@endsection
