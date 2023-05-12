@if(session("sistema"))
    @php
        $id_unidad = session()->get("id_unidad");
        $grupo= session()->get("grupo");
        $unidad = session()->get("unidad");
        $ponde = session()->get('ponderacion');
    @endphp
    <div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <form method="POST" action="{{ route('plan-sec-did.store')}}" role="form" onsubmit="return validar()" enctype="multipart/form-data" id="form" class="verificar">
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                        <input type="number" name="id_unidad" value="{{$id_unidad}}" hidden>
                        <input type="number" name="grupo" value="{{$grupo}}" hidden>
                        <table class="table" style="table-layout: fixed;">
                            <tr>
                                <th colspan="4" style="text-align: center;">Criterios de Evaluacion</th>
                            </tr>
                            <tr>
                                <td>ejes</td>
                                <td>Competencia</td>
                                <td>factor</td>
                                <td>ponderacion</td>
                            </tr>
                            <tr>
                                <td>Ser</td>
                                <td rowspan="4" style="text-align: justify; vertical-align: middle; border: 1px solid black;">{{$unidad->competencia}}</td>
                                <td>
                                    <textarea rows="4" cols="25" name="factorSer" required></textarea>
                                </td>
                                <td>
                                    <input id="p1" type="number" name="ponderacionSer" required>
                                </td>
                            </tr>
                            <tr>
                                <td>Convivir</td>

                                <td>
                                    <textarea rows="4" cols="25" name="factorConvivir" required></textarea>
                                </td>
                                <td>
                                    <input id="p2" type="number" name="ponderacionConvivir" required >
                                </td>
                            </tr>
                            <tr>
                                <td>Saber</td>
                                <td>
                                    <textarea rows="4" cols="25" name="factorSaber" required></textarea>
                                </td>
                                <td>
                                    <input id="p3" type="number" name="ponderacionSaber" required value="{{$ponde[0]->ponderacion}}">
                                </td>
                            </tr>
                            <tr>
                                <td>Hacer</td>
                                <td>
                                    <textarea rows="4" cols="25" name="factorHacer" required></textarea>
                                </td>
                                <td>
                                    <input id="p4" type="number" name="ponderacionHacer" required >
                                </td>
                                <input type="text" id="csrf" value="{{csrf_token()}}" hidden>
                            </tr>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button id="guardar" type="submit" class="btn btn-primary verificar" >Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </form>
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
<script type="text/javascript">
    function validar(){
        var p1 = document.getElementById('p1').value;
        var p2 = document.getElementById('p2').value;
        var p3 = document.getElementById('p3').value;
        var p4 = document.getElementById('p4').value;
        var s = document.getElementById('guardar');
        var total = parseInt(p1)+parseInt(p2)+parseInt(p3)+parseInt(p4);
        if (total === 100) {
            document.getElementById('guardar').disabled = true;
            return true;
        }else{
            alert('La suma de la seccion de ponderación debe dar como resultado un valor de 100!, Verifique su información!.');
            return false;
        }
    }
</script>
