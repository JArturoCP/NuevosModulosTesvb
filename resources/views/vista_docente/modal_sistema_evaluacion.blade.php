@if(session("sistema"))
    @php
        $id_unidad = session()->get("id_unidad");
        $grupo= session()->get("grupo");
        $unidad = session()->get("unidad");
        $ponde = session()->get('ponderacion');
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
       .modal-header
       {
           text-align: center;
       }
    </style>
    <div class="modal fade bd-example-modal-md" id="unidad_subtema" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="align-items: center">
        <div class="modal-dialog modal-xl">
            <div class="modal-content rounded">
                <div class="modal-header" style="background-color: #1a386a; color: white; border-bottom: none; text-align: center">
                    <h5 class="modal-title" id="myLargeModalLabel" style="text-align: center">Criterios de Evaluación</h5>
                </div>
                <form method="POST" action="{{ route('plan-sec-did.store') }}" role="form" onsubmit="return validar()" enctype="multipart/form-data" id="form" class="verificar">
                    @csrf
                    <div class="modal-body w1-container" style="background-color: white; font-family: sans-serif;">
                        <input type="number" name="id_unidad" value="{{$id_unidad}}" hidden>
                        <input type="number" name="grupo" value="{{$grupo}}" hidden>
                        <table class="table" style="table-layout: initial">
                            <tr>
                                <td>Ejes</td>
                                <td>Factor</td>
                                <td>Ponderación</td>
                            </tr>
                            <tr>
                                <td>Ser</td>
                                <td>
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="factorSer[]" value="Puntualidad">Puntualidad</label>
                                    </div>
                                </td>
                                <td>
                                    <input id="p1" type="number" name="ponderacionSer" required>
                                </td>
                            </tr>
                            <tr>
                                <td>Convivir</td>
                                <td>
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="factorConvivir[]" value="Participación"> Participación</label>
                                    </div>
                                </td>
                                <td>
                                    <input id="p2" type="number" name="ponderacionConvivir" required>
                                </td>
                            </tr>
                            <tr>
                                <td>Saber</td>
                                <td>
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="factorSaber[]" value="ABP">ABP</label>
                                        <label><input type="checkbox" name="factorSaber[]" value="Examen">Examen</label>

                                    </div>
                                </td>
                                <td>
                                    <input id="p3" type="number" name="ponderacionSaber" required value="{{$ponde[0]->ponderacion}}">
                                </td>
                            </tr>
                            <tr>
                                <td>Hacer</td>
                                <td>
                                    <div class="checkbox-group">
                                        <label><input type="checkbox" name="factorHacer[]" value="Tareas">Tareas</label>
                                        <label><input type="checkbox" name="factorHacer[]" value="Practicas">Practicas</label>
                                        <label><input type="checkbox" name="factorHacer[]" value="Ejercicios">Ejercicios</label>
                                    </div>
                                </td>
                                <td>
                                    <input id="p4" type="number" name="ponderacionHacer" required>
                                </td>

                                <input type="text" id="csrf" value="{{csrf_token()}}" hidden>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button id="guardar" type="submit" class="btn btn-primary verificar">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endif




{{--

<script type="text/javascript">
    function check(form){
        var p1 = document.getElementById('p1').value;
        var p2 = document.getElementById('p2').value;
        var p3 = document.getElementById('p3').value;
        var p4 = document.getElementById('p4').value;
        var total = parseInt(p1)+parseInt(p2)+parseInt(p3)+parseInt(p4);
        var bool = form.checkValidity();
            if(bool){
                if (parseInt(total) === 100) {
                    form.submit();
                }else{
                    alert('La suma de la seccion de ponderación debe dar como resultado un valor de 100!, Verifique su información!.');
                    return false;
                }
            }
    }

</script>
--}}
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

