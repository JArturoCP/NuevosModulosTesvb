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
                            @foreach($materias as $descripcion => $materiaGroup)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="semestre-{{$descripcion}}-tabs" href="#semestre-{{$descripcion}}btn"
                                            data-toggle="tab" data-bs-target="#semestre-{{$descripcion}}" type="button"
                                            role="tab" aria-controls="semestre-{{$descripcion}}"
                                            aria-selected="false"
                                            data-toggle="tooltip" title="Semestre {{$descripcion}}">
                                        {{ $descripcion }} <!-- Asegúrate de que 'descripcion' sea el semestre -->
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">
                            @foreach($materias as $descripcion => $materiaGroup)
                                <div class="tab-pane" id="semestre-{{$descripcion}}btn" role="tabpanel"
                                     aria-labelledby="semestre-{{$descripcion}}-tab">
                                    <div class="container px-4 py-5" id="hanging-icons">
                                        <div class="my-3 p-3 bg-body rounded shadow-sm" style="background-color: white">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Materia</th>
                                                    <th scope="col">Grupo</th>
                                                    <th scope="col" style="text-align: center">Acciones</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($materiaGroup as $mat)
                                                    <tr>
                                                        <td>{{ $mat->materia }}</td>
                                                        <td>{{ $mat->grupo }}</td>
                                                        <td style="text-align: center;">
                                                            <!-- Contenedor de botones -->
                                                            <div class="btn-group" role="group" aria-label="Botones de acción" style="display: flex; justify-content: center; gap: 15px;">

                                                                <!-- Botón de Ver PDF (Visible si el estado es 1) -->
                                                                @if($mat->id_estado == 1)
                                                                    @php
                                                                        $colorButton = !empty($mat->comentario) ? 'btn-danger' : 'btn-primary'; // Cambiar color a rojo si tiene comentario
                                                                    @endphp

                                                                    <!--
                                                                    <a class="btn {{ $colorButton }} btn-sm" type="button" data-toggle="tooltip" title="Gestionar Planeación de {{ $mat->materia }}"
                                                                       href="{{ url('ver_pdf', [$mat->id_materia, $mat->grupo]) }}" style="border-radius: 8px; padding: 8px 16px;">
                                                                        <i class="fas fa-external-link-alt"></i> Ver PDF
                                                                    </a>
                                                                @endi
                                                                -->
                                                                <form action="{{ route('generatePdf', ['id_materia' => $mat->id_materia, 'grupoID' => $mat->id_encabezado]) }}" method="POST" target="_blank" style="display: inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="id_encabezado" value="{{$mat->id_encabezado}}">
                                                                    <button class="btn {{ $colorButton }} btn-sm" type="submit" data-toggle="tooltip" title="Gestionar Planeación de {{ $mat->materia }}"
                                                                            style="border-radius: 8px; padding: 8px 16px;">
                                                                        <i class="fas fa-external-link-alt"></i> Ver PDF
                                                                    </button>
                                                                </form>

                                                                @endif
                                                                @if($mat->materia == 'DESARROLLO DE APLICACIONES MOILES (OPTATIVA)')
                                                                    @dd($mat->id_materia, $mat->grupo);
                                                                @endif


                                                                <!-- Botón de Aceptar (Visible si el estado es 1) -->
                                                                @if($mat->id_estado == 1)
                                                                    <form action="{{ url('actualizar_estado', [$mat->id_materia, $mat->grupo, 2]) }}" method="POST" style="display: inline;">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-success btn-sm" data-toggle="tooltip"
                                                                                title="Aceptar Planeación de {{ $mat->materia }}" style="border-radius: 8px; padding: 8px 16px;">
                                                                            <i class="fas fa-check"></i> Aceptar
                                                                        </button>
                                                                    </form>
                                                                @endif

                                                                <!-- Botón de Correcciones (Visible si el estado es 1) -->
                                                                @if($mat->id_estado == 1)
                                                                    <a class="btn btn-warning btn-sm" type="button" data-toggle="modal" title="Correcciones en Planeación de {{ $mat->materia }}"
                                                                       href="javascript:void(0);" data-target="#modalCorrecciones{{ $mat->id_materia }}-{{ $mat->grupo }}" style="border-radius: 8px; padding: 8px 16px;">
                                                                        <i class="fas fa-pencil-alt"></i> Correcciones
                                                                    </a>
                                                                @endif

                                                                <!-- Botón de Ver Comentarios (Visible si el estado es 3) -->
                                                                @if($mat->id_estado == 3)
                                                                    <a class="btn btn-info btn-sm" type="button" data-toggle="modal" title="Ver Comentarios de {{ $mat->materia }}"
                                                                       href="javascript:void(0);" data-target="#modalComentarios{{ $mat->id_materia }}-{{ $mat->grupo }}"
                                                                       onclick="loadComentarios({{ $mat->id_materia }}, {{ $mat->grupo }})" style="border-radius: 8px; padding: 8px 16px;">
                                                                        <i class="fas fa-comments"></i> Ver Comentarios
                                                                    </a>
                                                                @endif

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

    <!-- Modal de Correcciones -->
    @foreach($materias as $descripcion => $materiaGroup)
        @foreach($materiaGroup as $mat)
            <div class="modal fade" id="modalCorrecciones{{ $mat->id_materia }}-{{ $mat->grupo }}" tabindex="-1" aria-labelledby="modalCorreccionesLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalCorreccionesLabel">Correcciones para {{ $mat->materia }} - Grupo {{ $mat->grupo }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ url('actualizar_estado', [$mat->id_materia, $mat->grupo, 3]) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="comentarios">Comentarios:</label>
                                    <textarea class="form-control" id="comentarios" name="comentarios" rows="4" placeholder="Escribe las correcciones aquí..."></textarea>
                                </div>
                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-warning mt-3">Enviar Correcciones</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

    <!-- Modal para Ver Comentarios -->
    @foreach($materias as $descripcion => $materiaGroup)
        @foreach($materiaGroup as $mat)
            <div class="modal fade" id="modalComentarios{{ $mat->id_materia }}-{{ $mat->grupo }}" tabindex="-1" aria-labelledby="modalComentariosLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalComentariosLabel">Comentarios para {{ $mat->materia }} - Grupo {{ $mat->grupo }}</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <!-- Los comentarios se cargarán aquí -->
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

    <!-- Toast -->
    <div class="toast" id="toast" style="position: absolute; top: 20px; right: 20px; z-index: 9999;" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <strong class="mr-auto">Notificación</strong>
            <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="toast-body">
            {{ session('success') }}
        </div>
    </div>

    @if(session('success'))
        <script>
            $(document).ready(function () {
                $('#toast').toast('show'); // Mostrar el toast
            });
        </script>
    @endif

    <script>
        function loadComentarios(id_materia, grupo) {
            // Realizar una solicitud AJAX para obtener los comentarios
            $.ajax({
                url: '/ver_comentarios/' + id_materia + '/' + grupo, // Ruta para obtener los comentarios
                method: 'GET',
                success: function(response) {
                    // Si la solicitud es exitosa, cargar los comentarios en el modal
                    $('#modalComentarios' + id_materia + '-' + grupo + ' .modal-body').html(response.comentarios);
                    $('#modalComentarios' + id_materia + '-' + grupo).modal('show'); // Mostrar el modal
                },
                error: function() {
                    alert('Hubo un error al cargar los comentarios.');
                }
            });
        }
    </script>

    @section('scripts')
        <script>
            $(document).ready(function () {
                $("a[data-toggle='modal']").click(function (e) {
                    e.preventDefault(); // Evitar el comportamiento predeterminado del enlace
                    var targetModal = $(this).data('target');
                    $(targetModal).modal('show'); // Abrir el modal
                });
            });
        </script>
    @endsection
@endsection
