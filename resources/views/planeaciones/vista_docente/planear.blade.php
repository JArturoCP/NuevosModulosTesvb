@extends('layouts.template')
@section('content')
    <style>
        .custom-badge {
            background-color: #43a1d2;
            color: white;
            border-radius: 12px;
            padding: 5px 10px;
            display: flex;
            align-items: center;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin: 0;
        }
        .custom-badge i {
            margin-right: 5px;
        }
        .custom-badge .text {
            display: flex;
            flex-direction: column;
        }
        .custom-badge .name {
            font-weight: bold;
        }
    </style>
    <div class="w3-card-4" style="max-width: 1000rem;">

        @if(isset($vista_docente) && count($vista_docente) > 0)
            <div class="d-flex justify-content-end align-items-center mb-2">
                <div class="custom-badge">
                    <i class="fas fa-user-tie"></i>
                    <div class="text">
                        <div class="name">{{ $vista_docente[0]->nombre }}</div>
                        <div class="small">{{ $vista_docente[0]->periodo }}</div>
                    </div>
                </div>
            </div>
        @endif

        <div class="w3-card-4 " style="max-width: 1000rem;">

        <header class="w3-container" style="background-color: #1a386a">
            <h1 style="color: white; font-size: 1.75rem;">Asignaturas del Programas De Estudios</h1>
        </header>
        <div class="w3-container">
            <nav aria-label="breadcrumb" style="margin-top: 20px;">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/vista_docentes">Programas de Estudio.</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Asignaturas del Programas De Estudios</li>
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
                                   href="{{url('get_temario', [$materias->id_temario, $materias->grupo, $materias->id_encabezado])}}">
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
