@extends('layouts.template')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-11">
                <h2>Listado de Preguntas de Informe</h2>
                <a type="button" data-toggle="modal" data-target="#preguntas" class="btn btn-success mb-2">Crear nueva pregunta</a>
                @include("investigacion.preguntas.create")

                <table class="table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php $contador = 1; @endphp
                    @foreach($preguntas as $pregunta)
                        <tr>
                            <td>{{ $contador }}</td>
                            <td>{{ $pregunta->descripcion }}</td>
                            <td>
                                <a type="button" data-toggle="modal" data-target="#preguntas_edit" class="btn btn-warning mb-2">Editar</a>
                                @include("investigacion.preguntas.edit")
                                <form id="formEliminar_{{ $pregunta->id_pregunta }}" action="{{ route('preguntas-informe.destroy', $pregunta->id_pregunta) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btnEliminar" data-id="{{ $pregunta->id_pregunta }}">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @php $contador++; @endphp
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btnEliminar').forEach(btn => {
                btn.addEventListener('click', function () {
                    let preguntaId = this.getAttribute('data-id');
                    let form = document.getElementById('formEliminar_' + preguntaId);

                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: '¿Deseas borrar esta pregunta?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, borrar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Si el usuario confirma, envía el formulario para eliminar la pregunta
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
