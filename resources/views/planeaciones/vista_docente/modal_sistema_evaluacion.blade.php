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

<div class="modal fade bd-example-modal-md" id="criterios" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="align-items: center">
    <div class="modal-dialog modal-xl">
        <div class="modal-content rounded">
            <div class="modal-header" style="background-color: #1a386a; color: white; border-bottom: none; text-align: center">
                <h5 class="modal-title" id="myLargeModalLabel">Criterios de Evaluación</h5>
            </div>
            <form method="POST" action="{{ route('plan-sec-did.store') }}" role="form" onsubmit="return validar()" enctype="multipart/form-data" id="form" class="verificar">
                @csrf
                <input type="hidden" name="id_unidad" value="{{ $id_unidad }}">
                <input type="hidden" name="grupo" value="{{ $grupo }}">
                <input type="hidden" name="id_encabezado" value="{{ $planEncabezado[0]->id_encabezado }}">

                <div class="modal-body w1-container" style="background-color: white; font-family: sans-serif;">
                    <div class="alert alert-info">
                        <strong>Información importante:</strong> El eje <strong>Saber</strong> no debe exceder el <strong>30%</strong> y el eje <strong>Hacer</strong> no debe exceder el <strong>60%</strong>.
                    </div>
                    <table class="table" style="table-layout: initial">
                        <tr>
                            <th>Ejes</th>
                            <th>Factor</th>
                        </tr>
                        @foreach($ejes as $eje)
                            <tr class="border-2 border-bottom-primary">
                                <td>{{ $eje->descripcion }}</td>
                                <td>
                                    <div class="row g-1">
                                        @if($eje->getFactores($id_unidad, $id_temario, $grupo, $id_encabezado)-> isEmpty())
                                            <div class="alert alert-warning" role="alert">
                                                No Hay Factores Seleccionados Para Este Eje.
                                            </div>
                                        @else
                                        @foreach($eje->getFactores($id_unidad, $id_temario, $grupo, $id_encabezado) as $key => $factor)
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
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                    <h5 class="alert alert-primary" id="messageTotal">Total:</h5>
                </div>

                <div class="modal-footer">
                    <button id="btnSubmit" type="submit" class="btn btn-primary verificar" disabled>Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        // Inicializar la visibilidad de los campos de ponderación
        $(".btn_factor").each(function() {
            var id = $(this).data("id");
            $("#ponderacion" + id).prop("hidden", !$(this).is(":checked"));
        });

        // Mostrar/ocultar la ponderación y calcular el total
        $(".btn_factor").click(function() {
            var id = $(this).data("id");
            $("#ponderacion" + id).prop("hidden", !$(this).is(":checked"));
            sumPonderacion(); // Calcular la suma al cambiar el checkbox
        });

        // Calcular la suma cuando cambie el valor de ponderación
        $(".ponderacion-input").on("keyup change", function() {
            sumPonderacion(); // Calcular la suma al cambiar el valor
        });

        // Mostrar el modal si es necesario
        @if($show_modal)
        $("#criterios").modal();
        @endif
    });

    function sumarPonderacionCriterios() {
        var totalFactores = 0; // Reiniciar el total
        var sumaSaber = 0; // Suma del eje Saber
        var sumaHacer = 0; // Suma del eje Hacer
        var banAll = true; // Bandera para verificar si hay valores válidos

        // Recorremos cada checkbox y su ponderación
        $(".btn_factor").each(function() {
            if ($(this).is(":checked")) {
                var id = $(this).data("id");
                var valor = parseFloat($("#ponderacion" + id).val());

                if (!isNaN(valor) && valor >= 0) {
                    totalFactores += valor; // Sumar al total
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

        // Actualizar el mensaje de total
        $("#messageTotal").text("Total: " + totalFactores);

        // Validaciones para los ejes Saber y Hacer
        if (sumaSaber > 30) {
            Swal.fire({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Saber' no debe exceder 30.",
                icon: "error",
                button: "Aceptar"
            });
            $("#btnSubmit").prop("disabled", true); // Deshabilitar botón si hay error
            return; // Salir de la función
        }

        if (sumaHacer > 60) {
            Swal.fire({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Hacer' no debe exceder 60.",
                icon: "error",
                button: "Aceptar"
            });
            $("#btnSubmit").prop("disabled", true); // Deshabilitar botón si hay error
            return; // Salir de la función
        }

        // Habilitar el botón de enviar solo si el total es 100
        if (totalFactores === 100 && banAll) {
            $("#btnSubmit").prop("disabled", false);
            $(".btn_factor").not(':checked').prop("disabled", true); // Deshabilitar los no seleccionados
        } else {
            $("#btnSubmit").prop("disabled", true);
            $(".btn_factor").prop("disabled", false); // Permitir seguir cambiando los factores
        }
    }
</script>
