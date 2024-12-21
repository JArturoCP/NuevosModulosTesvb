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
        <div class="w3-card-4 " style="max-width: 1000rem;">
            <header class="w3-container" style="background-color: #1a386a">
                <h1 style="color: white; font-size: 1.75rem;">Asignaturas del Programas De Estudios: {{ $nombre_carrera }}</h1>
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
                        @php
                            $current_semester = null;
                        @endphp
                        @foreach($materias_docenteA as $materias)
                            @php
                                $semester = intval(substr($materias->grupo, 0, 1));
                            @endphp

                            @if($semester !== $current_semester)
                                @php
                                    $current_semester = $semester;
                                @endphp
                                <tr>
                                    <th colspan="3" style="background: #4A5568; color: #FFFFFF; padding: 10px; text-align: center; font-size: 18px; border-radius: 5px;">
                                        Materias de {{ $current_semester }} semestre
                                    </th>
                                </tr>
                            @endif
                            <tr>
                                <td>{{ $materias->materia }}</td>
                                <td>{{ $materias->grupo }}</td>
                                <td>
                                    <a type="button" data-toggle="tooltip"
                                       title="Gestionar Planeación de {{ $materias->materia }}"
                                       href="{{ url('ver_pdf', [$materias->id_materia, $materias->grupo]) }}">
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
        @if(session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '¡Oops!',
                    text: '{{ session('error') }}',
                    background: '#f8d7da',
                    color: '#721c24',
                    showConfirmButton: true,
                    confirmButtonText: 'Cerrar',
                    confirmButtonColor: '#721c24',
                    customClass: {
                        popup: 'custom-popup',
                    },
                    backdrop: 'rgba(0, 0, 0, 0.4)',
                    position: 'center',
                    allowOutsideClick: false,
                    timer: 5000,
                });
            </script>
        @endif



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
            .custom-popup {
                border-radius: 10px;  /* Bordes redondeados */
                padding: 20px;  /* Espaciado interno */
                font-family: 'Arial', sans-serif;  /* Fuente más moderna */
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);  /* Sombra suave */
                max-width: 500px;  /* Ancho máximo del popup */
                width: 90%;  /* Ancho del popup en porcentaje */
            }

            .swal2-popup {
                border-radius: 10px;  /* Bordes redondeados */
                font-size: 18px;  /* Tamaño de fuente */
                padding: 30px;  /* Espaciado interno */
            }

            .swal2-title {
                font-weight: bold;
                color: #721c24;  /* Color del título */
            }

            .swal2-text {
                font-size: 16px;  /* Tamaño de texto */
                color: #721c24;  /* Color del texto */
            }


        </style>
@endsection
