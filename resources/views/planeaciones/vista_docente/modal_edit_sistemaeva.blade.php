<?php
$id_unidad = session()->get("id_unidad");
$grupo = session()->get("grupo");
$unidad = session()->get("unidad");
$show_modal = session()->get("show_modal", false);
$criterios_guardados = session()->get('criterios_guardados', collect());

session()->forget("show_modal");
?>

<style>
    .modal-content {
        border-radius: 10px;
    }
    .modal-body td {
        border: 1px solid #ccc;
        border-radius: 5px;
        padding: 8px;
        font-weight: bold;
        font-style: italic;
    }
    .modal-header {
        text-align: center;
    }
</style>

<!-- Modal -->
<div class="modal fade" id="modalcriteriosedit" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content rounded">
            <div class="modal-header" style="background-color: #1a386a; color: white; border-bottom: none;">
                <h5 class="modal-title" id="myLargeModalLabel">Criterios de Evaluación</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('plan-sec-did.update') }}" role="form" onsubmit="return validar()" enctype="multipart/form-data" id="form">
                @csrf
                @method('PUT')
                <input type="hidden" name="id_unidad" value="{{ $id_unidad }}">
                <input type="hidden" name="grupo" value="{{$grupo}}">
                <input type="hidden" name="id_encabezado" value="{{ $planEncabezado[0]->id_encabezado }}">

                <div class="modal-body" style="background-color: white; font-family: sans-serif;">
                    <div class="alert alert-info">
                        <strong>Información importante:</strong> El eje <strong>Saber</strong> no debe exceder el <strong>30%</strong> y el eje <strong>Hacer</strong> no debe exceder el <strong>60%</strong>.
                    </div>
                    <table class="table" style="table-layout: initial">
                        <thead>
                        <tr>
                            <th>Ejes</th>
                            <th>Factor</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($ejes as $eje)
                            <tr class="border-2 border-bottom-primary">
                                <td>{{ $eje->descripcion }}</td>
                                <td>
                                    <div class="row g-1">
                                        @foreach($eje->getFactores($id_unidad, $id_temario, $grupo, $planEncabezado[0]->id_encabezado) as $key => $factor)
                                            <div class="col-2">
                                                <label>
                                                    <input type="checkbox" name="factores[]" value="{{ $key }}" data-id="{{ $key }}" class="factor-checkbox btn_factor"
                                                        {{ $criterios_guardados->contains('id_factor', $key) ? 'checked' : '' }}>
                                                    {{ $factor }}
                                                </label>
                                            </div>
                                            <div class="col-2">
                                                <input type="number" id="ponderacion{{ $key }}" name="ponderacion[{{ $key }}]" class="form-control ponderacion-input"
                                                       value="{{ $criterios_guardados->where('id_factor', $key)->first()->ponderacion ?? 0 }}">
                                            </div>
                                    @endforeach
                                        {{--@php
                                            $factores = $eje->getFactores($id_temario, $grupo, $id_unidad);
                                        @endphp

                                        @if($factores->isEmpty())
                                            <div class="alert alert-warning" role="alert">
                                                Selecciona productos para poder llenar el sistema de evaluación.
                                            </div>
                                        @else
                                            @foreach($factores as $factor)
                                                <div class="col-2">
                                                    <label>
                                                        <input type="checkbox" name="factores[]" value="{{ $factor->id_factor }}" data-id="{{ $factor->id_factor }}" class="factor-checkbox btn_factor"
                                                            {{ $criterios_guardados->contains('id_factor', $factor->id_factor) ? 'checked' : '' }}>
                                                        {{ $factor->desc_factor }}
                                                    </label>
                                                </div>
                                                <div class="col-2">
                                                    <input type="number" id="ponderacion{{ $factor->id_factor }}" name="ponderacion[{{ $factor->id_factor }}]" class="form-control ponderacion-input"
                                                           value="{{ $criterios_guardados->where('id_factor', $factor->id_factor)->first()->ponderacion ?? 0 }}">
                                                </div>
                                            @endforeach
                                        @endif--}}


                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <h5 class="alert alert-primary" id="messageTotal">Total:</h5>
                </div>

                <div class="modal-footer">
                    <button id="btnSubmit" type="submit" class="btn btn-primary" disabled>Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        // Mostrar el modal si está configurado
        @if($show_modal)
        $("#criterios").modal('show');
        sumPonderacion(); // Llama a sumPonderacion al abrir el modal
        @endif

        // Mostrar u ocultar las ponderaciones según los checkboxes seleccionados
        $("#criterios .btn_factor").each(function() {
            var id = $(this).data("id");
            $("#criterios #ponderacion" + id).prop("hidden", !$(this).is(":checked"));
        });

        // Recalcular la suma de ponderaciones al interactuar con checkboxes
        $("#criterios .btn_factor").on("change", function() {
            var id = $(this).data("id");
            $("#criterios #ponderacion" + id).prop("hidden", !$(this).is(":checked")); // Mostrar/Ocultar el input
            sumPonderacion(); // Recalcular la suma de ponderaciones
        });

        // Recalcular la suma cuando cambien los valores de ponderación
        $("#criterios .ponderacion-input").on("keyup change", function() {
            sumPonderacion(); // Recalcular la suma de ponderaciones cuando cambia el valor
        });

        // Reiniciar las sumas cuando se abre el modal
        $('#criterios').on('shown.bs.modal', function () {
            sumPonderacion(); // Calcular la suma basada en los valores iniciales
        });
    });

    // Función para sumar las ponderaciones seleccionadas
    function sumPonderacion() {
        var totalFactores = 0; // Reiniciamos el total a 0
        var sumaSaber = 0;
        var sumaHacer = 0;
        var banAll = true;

        // Recorremos cada checkbox y su respectiva ponderación
        $("#criterios .btn_factor").each(function() {
            if ($(this).is(":checked")) {
                var id = $(this).data("id");
                var valor = parseFloat($("#criterios #ponderacion" + id).val());  // Utilizamos el ID único para el input

                if (!isNaN(valor) && valor >= 0) {
                    totalFactores += valor; // Sumar el valor al total
                    var descripcionEje = $(this).closest('tr').find('td:first').text();
                    if (descripcionEje.includes('Saber')) {
                        sumaSaber += valor; // Sumar al eje Saber
                    } else if (descripcionEje.includes('Hacer')) {
                        sumaHacer += valor; // Sumar al eje Hacer
                    }
                } else {
                    banAll = false; // Hay un valor no válido
                }
            }
        });

        // Actualizar el mensaje de total, se divide el valor total entre 2 para evitar duplicar
        $("#criterios #messageTotal").text("Total: " + totalFactores );

        // Validaciones
        if (sumaSaber > 30) { // Se debe validar contra 30%
            Swal.fire({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Saber' no debe exceder 30.",
                icon: "error",
                button: "Aceptar"
            });
            $("#btnSubmit").prop("disabled", true); // Deshabilitar botón si hay error
            return; // Salir de la función
        }

        if (sumaHacer > 60) { // Se debe validar contra 60%
            Swal.fire({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Hacer' no debe exceder 60.",
                icon: "error",
                button: "Aceptar"
            });
            $("#btnSubmit").prop("disabled", true); // Deshabilitar botón si hay error
            return; // Salir de la función
        }

        // Habilitar el botón de enviar solo si el total es 200 (que realmente da 100)
        if (totalFactores === 100 && banAll) {
            $("#btnSubmit").prop("disabled", false);
            $("#criterios .btn_factor").not(':checked').prop("disabled", true); // Deshabilitar los no seleccionados
        } else {
            $("#btnSubmit").prop("disabled", true);
            $("#criterios .btn_factor").prop("disabled", false); // Permitir seguir cambiando los factores
        }
    }
</script>
