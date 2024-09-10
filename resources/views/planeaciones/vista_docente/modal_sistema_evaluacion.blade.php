<?php
$id_unidad = session()->get("id_unidad");
$grupo = session()->get("grupo");
$unidad = session()->get("unidad");
$show_modal = session()->get("show_modal", false);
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
                <h5 class="modal-title" id="myLargeModalLabel" style="text-align: center">Criterios de Evaluación</h5>
            </div>
            <form method="POST" action="<?php echo e(route('plan-sec-did.store')); ?>" role="form" onsubmit="return validar()" enctype="multipart/form-data" id="form" class="verificar">
                <?php echo csrf_field(); ?>
                <div class="modal-body w1-container" style="background-color: white; font-family: sans-serif;">
                    <input type="number" name="id_unidad" value="<?php echo e($id_unidad); ?>" hidden>
                    <input type="number" name="grupo" value="<?php echo e($grupo); ?>" hidden>
                    <input type="number" name="id_encabezado" value="<?php echo e($planEncabezado[0]->id_encabezado); ?>" hidden>

                    <table class="table" style="table-layout: initial">
                        <tr>
                            <th>Ejes</th>
                            <th>Factor</th>
                        </tr>
                        <?php $__currentLoopData = $ejes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eje): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-2 border-bottom-primary">
                            <td><?php echo e($eje->descripcion); ?></td>
                            <td>
                                <div class="row g-1">
                                        <?php $__currentLoopData = $eje->getFactores(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $factor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-2">
                                        <label>
                                            <input type="checkbox" name="factores[]" value="<?php echo e($key); ?>" data-id="<?php echo e($key); ?>" class="factor-checkbox btn_factor">
                                                <?php echo e($factor); ?>

                                        </label>
                                    </div>
                                    <div class="col-2">
                                        <input type="number" hidden id="ponderacion<?php echo e($key); ?>" name="ponderacion[<?php echo e($key); ?>]" class="form-control ponderacion-input" value="0">
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </table>
                    <h5 class="alert alert-primary" id="messageTotal">
                        Total:
                    </h5>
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
        $(".btn_factor").click(function() {
            var id = $(this).data("id");

            if (!$(this).is(":checked")) {
                $("#ponderacion" + id).prop("hidden", true).val(0); // Oculta y resetea el input si se desmarca
            } else {
                $("#ponderacion" + id).prop("hidden", false);
            }
            sumPonderacion();
        });

        $(".ponderacion-input").on("keyup change", function() {
            sumPonderacion();
        });

        <?php if($show_modal): ?>
        $("#criterios").modal();
        <?php endif; ?>
    });

    function sumPonderacion() {
        var totalFactores = 0;
        var sumaSaber = 0;
        var sumaHacer = 0;
        var banAll = true;

        $("#btnSubmit").prop("disabled", true); // Botón deshabilitado inicialmente

        $(".btn_factor").each(function() {
            if ($(this).is(":checked")) {
                var id = $(this).data("id");
                var valor = parseFloat($("#ponderacion" + id).val());

                if (!isNaN(valor) && valor > 0) {
                    totalFactores += valor;

                    // Detectar a qué eje pertenece la ponderación según su descripción
                    var descripcionEje = $(this).closest('tr').find('td:first').text();
                    if (descripcionEje.includes('Saber')) {
                        sumaSaber += valor;
                    } else if (descripcionEje.includes('Hacer')) {
                        sumaHacer += valor;
                    }
                } else {
                    banAll = false;
                }
            }
        });

        $("#messageTotal").text("Total: " + totalFactores);

        // Validaciones específicas para Saber y Hacer
        if (sumaSaber > 30) {
            swal({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Saber' no debe exceder 30.",
                icon: "error",
                button: "Aceptar"
            });
            return false;
        }

        if (sumaHacer > 60) {
            swal({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Hacer' no debe exceder 60.",
                icon: "error",
                button: "Aceptar"
            });
            return false;
        }

        // Si el total de ponderaciones es 100, habilitar el botón de envío
        if (totalFactores === 100 && banAll) {
            $("#btnSubmit").prop("disabled", false);
            $(".btn_factor").not(':checked').prop("disabled", true); // Deshabilitar checkboxes no seleccionados
        } else {
            $(".btn_factor").prop("disabled", false); // Permitir seleccionar/deseleccionar
        }
    }

    // Validación en el envío del formulario
    function validar() {
        var totalFactores = 0;
        var sumaSaber = 0;
        var sumaHacer = 0;

        $(".btn_factor").each(function() {
            if ($(this).is(":checked")) {
                var id = $(this).data("id");
                var valor = parseFloat($("#ponderacion" + id).val());

                if (!isNaN(valor) && valor > 0) {
                    totalFactores += valor;

                    // Clasificación según eje
                    var descripcionEje = $(this).closest('tr').find('td:first').text();
                    if (descripcionEje.includes('Saber')) {
                        sumaSaber += valor;
                    } else if (descripcionEje.includes('Hacer')) {
                        sumaHacer += valor;
                    }
                }
            }
        });

        if (sumaSaber > 30) {
            swal({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Saber' no debe exceder 30.",
                icon: "error",
                button: "Aceptar"
            });
            return false;
        }

        if (sumaHacer > 60) {
            swal({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Hacer' no debe exceder 60.",
                icon: "error",
                button: "Aceptar"
            });
            return false;
        }

        if (totalFactores !== 100) {
            swal({
                title: "Error",
                text: "La suma de las ponderaciones debe ser igual a 100.",
                icon: "error",
                button: "Aceptar"
            });
            return false;
        }

        return true; // Si pasa todas las validaciones, se envía el formulario
    }
</script>

