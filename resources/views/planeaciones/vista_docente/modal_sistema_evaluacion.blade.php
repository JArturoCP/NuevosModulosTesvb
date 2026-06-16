@php
    $id_unidad = session()->get("id_unidad");
    $grupoModal = session()->get("grupo");
    $unidad = session()->get("unidad");
    $show_modal = session()->get("show_modal", false);
    $criterios_guardados = session()->get('criterios_guardados', collect());

    $idEncabezado = $planEncabezado[0]->id_encabezado ?? null;

    /*
     * Solo cargamos factores si el modal realmente debe mostrarse.
     * Si no, evitamos ejecutar consultas innecesarias al cargar la vista principal.
     */
    $puedeMostrarCriterios = $show_modal
        && !empty($id_unidad)
        && !empty($grupoModal)
        && !empty($id_temario);

    session()->forget("show_modal");
@endphp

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
                <input type="hidden" name="grupo" value="{{ $grupoModal }}">
                <input type="hidden" name="id_encabezado" value="{{ $idEncabezado }}">

                <div class="modal-body w1-container" style="background-color: white; font-family: sans-serif;">
                    <div class="alert alert-info">
                        <strong>Información importante:</strong>
                        El eje <strong>Saber</strong> no debe exceder el <strong>30%</strong>
                        y el eje <strong>Hacer</strong> no debe exceder el <strong>60%</strong>.
                    </div>

                    @if(!$puedeMostrarCriterios)
                        <div class="alert alert-warning">
                            No se ha seleccionado una unidad para registrar criterios de evaluación.
                        </div>
                    @else
                        <table class="table" style="table-layout: initial">
                            <tr>
                                <th>Ejes</th>
                                <th>Factor</th>
                            </tr>

                            @foreach($ejes as $eje)
                                @php
                                    /*
                                     * Antes se llamaba getFactores() dos veces por eje.
                                     * Ahora se consulta una sola vez y se reutiliza.
                                     */
                                    $factoresEje = collect($eje->getFactores($id_unidad, $id_temario, $grupoModal));
                                @endphp

                                <tr class="border-2 border-bottom-primary">
                                    <td>{{ $eje->descripcion }}</td>
                                    <td>
                                        <div class="row g-1">
                                            @if($factoresEje->isEmpty())
                                                <div class="alert alert-warning" role="alert">
                                                    No hay factores seleccionados para este eje.
                                                </div>
                                            @else
                                                @foreach($factoresEje as $key => $factor)
                                                    @php
                                                        $criterioGuardado = $criterios_guardados->firstWhere('id_factor', $key);
                                                    @endphp

                                                    <div class="col-2">
                                                        <label>
                                                            <input
                                                                type="checkbox"
                                                                name="factores[]"
                                                                value="{{ $key }}"
                                                                data-id="{{ $key }}"
                                                                class="factor-checkbox btn_factor"
                                                                {{ $criterioGuardado ? 'checked' : '' }}
                                                            >
                                                            {{ $factor }}
                                                        </label>
                                                    </div>

                                                    <div class="col-2">
                                                        <input
                                                            type="number"
                                                            id="ponderacion{{ $key }}"
                                                            name="ponderacion[{{ $key }}]"
                                                            class="form-control ponderacion-input"
                                                            value="{{ $criterioGuardado->ponderacion ?? 0 }}"
                                                        >
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    @endif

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
        $(".btn_factor").each(function() {
            var id = $(this).data("id");
            $("#ponderacion" + id).prop("hidden", !$(this).is(":checked"));
        });

        $(".btn_factor").click(function() {
            var id = $(this).data("id");
            $("#ponderacion" + id).prop("hidden", !$(this).is(":checked"));
            sumarPonderacionCriterios();
        });

        $(".ponderacion-input").on("keyup change", function() {
            sumarPonderacionCriterios();
        });

        sumarPonderacionCriterios();

        @if($show_modal)
        $("#criterios").modal();
        @endif
    });

    function sumarPonderacionCriterios() {
        var totalFactores = 0;
        var sumaSaber = 0;
        var sumaHacer = 0;
        var banAll = true;

        $(".btn_factor").each(function() {
            if ($(this).is(":checked")) {
                var id = $(this).data("id");
                var valor = parseFloat($("#ponderacion" + id).val());

                if (!isNaN(valor) && valor >= 0) {
                    totalFactores += valor;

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

        if (sumaSaber > 30) {
            Swal.fire({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Saber' no debe exceder 30.",
                icon: "error",
                button: "Aceptar"
            });

            $("#btnSubmit").prop("disabled", true);
            return false;
        }

        if (sumaHacer > 60) {
            Swal.fire({
                title: "Error",
                text: "La suma de las ponderaciones del eje 'Hacer' no debe exceder 60.",
                icon: "error",
                button: "Aceptar"
            });

            $("#btnSubmit").prop("disabled", true);
            return false;
        }

        if (totalFactores === 100 && banAll) {
            $("#btnSubmit").prop("disabled", false);
            $(".btn_factor").not(':checked').prop("disabled", true);
        } else {
            $("#btnSubmit").prop("disabled", true);
            $(".btn_factor").prop("disabled", false);
        }

        return true;
    }
</script>
