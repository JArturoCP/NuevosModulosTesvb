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
            <form method="POST" action="<?php echo e(route('plan-sec-did.update', $planEncabezado[0]->id_encabezado)); ?>" role="form" onsubmit="return validar()" enctype="multipart/form-data" id="form" class="verificar">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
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
                                            <input type="checkbox" name="factores[]" value="<?php echo e($key); ?>" data-id="<?php echo e($key); ?>" class="factor-checkbox btn_factor" <?php echo e(old('factores') && in_array($key, old('factores')) ? 'checked' : ''); ?>>
                                                <?php echo e($factor); ?>

                                        </label>
                                    </div>
                                    <div class="col-2">
                                        <input type="number" id="ponderacion<?php echo e($key); ?>" name="ponderacion[<?php echo e($key); ?>]" class="form-control ponderacion-input" value="<?php echo e(old('ponderacion.'.$key, 0)); ?>" <?php echo e(old('factores') && in_array($key, old('factores')) ? '' : 'hidden'); ?>>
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

<script>
    function calcularSumaPonderaciones() {
        var inputsPonderacion = document.getElementsByClassName('ponderacion-input');
        var suma = 0;
        for (var i = 0; i < inputsPonderacion.length; i++) {
            var valor = parseFloat(inputsPonderacion[i].value);
            if (!isNaN(valor)) {
                suma += valor;
            }
        }
        document.getElementById('suma-ponderaciones').innerHTML = suma;
    }
</script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script type="text/javascript">
    function validar() {
        var p1 = document.getElementById('p1').value;
        var p2 = document.getElementById('p2').value;
        var p3 = document.getElementById('p3').value;
        var p4 = document.getElementById('p4').value;
        var total = parseInt(p1) + parseInt(p2) + parseInt(p3) + parseInt(p4);

        if (total === 100) {
            document.getElementById('guardar').disabled = true;
            return true;
        } else {
            swal({
                title: "Error",
                text: "La suma de la sección de ponderación debe ser igual a 100. Verifique su información.",
                icon: "error",
                button: "Aceptar"
            });
            return false;
        }
    }
</script>

<?php $__env->startPush("scripts"); ?>
<script type="text/javascript">

        $(document).ready(function (){
        $("#unidad_subtema").modal()
    })

    $(document).ready(function() {
        $(".btn_factor").click(function() {
            var id = $(this).data("id");

            if (!$(this).is(":checked"))
                $("#ponderacion" + id).prop("hidden", true)
            else
                $("#ponderacion" + id).prop("hidden", false)
            sumPonderacion();
        });
        $(".ponderacion-input").keyup(function() {
            sumPonderacion();
        });

        <?php if($show_modal): ?>
        $("#criterios").modal();
        <?php endif; ?>
    });

    function sumPonderacion() {
        var totalFactores = 0;
        var banAll = true;
        $("#btnSubmit").prop("disabled", true)

        $(".btn_factor").each(function() {
            if ($(this).is(":checked")) {
                var id = $(this).data("id");

                if (parseInt($("#ponderacion" + id).val()) > 0)
                    totalFactores += parseInt($("#ponderacion" + id).val());
                else
                    banAll = false;
            }
        });

        $("#messageTotal").text("Total: " + totalFactores)

        if (totalFactores == 100 && banAll) {
            $("#btnSubmit").prop("disabled", false);
            $(".btn_factor").not(':checked').prop("disabled", true);
        } else {
            $(".btn_factor").prop("disabled", false);
        }
    }
</script>
<?php $__env->stopPush(); ?>
