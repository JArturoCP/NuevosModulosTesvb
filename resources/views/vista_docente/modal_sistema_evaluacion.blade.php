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
                                <th>Ejes</th>
                                <th>Factor</th>
                            </tr>
                            @foreach($ejes as $eje)
                                <tr>
                                    <td>{{ $eje->descripcion }}</td>
                                    <td>
                                        <div class="row g-1">
                                            @foreach($eje->getFactores() as $key => $factor)
                                                <div class="col-2">
                                                    <label>
                                                        <input type="checkbox" name="factores[{{ $eje->id }}][]" value="{{ $key }}" class="factor-checkbox">
                                                        {{ $factor }}
                                                    </label>
                                                </div>
                                                <div class="col-2" style="">
                                                    <input type="number" name="ponderacion[{{ $eje->id }}][{{ $key }}]" required class="form-control ponderacion-input">
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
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



