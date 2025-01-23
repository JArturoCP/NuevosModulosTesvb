@if(session("edit_fecha_eva"))
    @php
        $id_unidad = session()->get("id_unidad");
        $grupo = session()->get("grupo");
        $fechas_dispo = session()->get("fechas_disp");
        $fechas_no = session()->get("fechas_no_disp");
        $fecha_evaluacion_no_disp = session()->get("fecha_evaluacion_no_disp");
        $unidad = session()->get("unidad");
        $controlAdmin = session()->get("controlAdmin");
        $fechas_semestre = array();
        $fechas_no_disp = array();
        $array = array();
        $unidad_anterior = session()->get("unidad_anterior");

        foreach ($fechas_dispo as  $value) {
            array_push($fechas_semestre, $value);
        }

        foreach ($fechas_no as $key => $fechas_de_ses) {
            foreach($fechas_de_ses as $value){
                array_push($fechas_no_disp, $value->fecha_sesion);
            }
        }

        foreach($fecha_evaluacion_no_disp as $fechas){
            foreach($fechas as $f){
                array_push($fechas_no_disp, $f->fecha_evaluacion);
                array_push($fechas_no_disp, $f->fecha_revision);
                array_push($fechas_no_disp, $f->fecha_entrega);
            }
        }

        // Excluir fechas de la evaluación actual
        $fechas_no_disp = array_diff($fechas_no_disp, [$controlAdmin->fecha_evaluacion, $controlAdmin->fecha_revision, $controlAdmin->fecha_entrega]);
        $array = array_diff($fechas_semestre, $fechas_no_disp);
    @endphp

    <div class="modal fade bd-example-modal-lg" id="edit_subtema" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <form method="POST" action="{{ route('ControlAdmin.update', $controlAdmin->id_control_admin)}}" role="form" enctype="multipart/form-data">
                @method('PATCH')
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                        <input type="number" name="id_unidad" value="{{ $id_unidad }}" hidden>
                        <input type="number" name="grupo" value="{{ $grupo }}" hidden>

                        <table class="table" style="table-layout: fixed;">
                            <tr>
                                <th colspan="4" style="text-align: center;">Editar Fecha Evaluación</th>
                            </tr>
                            <tr>
                                <td>Unidad</td>
                                <td>Fecha de Evaluación</td>
                                <td>Fecha de Revisión de la Evaluación</td>
                                <td>Fecha de Entrega a Servicios Escolares</td>
                                @if($unidad->numero)
                                    <th>Acciones</th>
                                @endif
                            </tr>
                            <tr>
                                <td>{{ $unidad->numero }}.- {{ $unidad->nombre }}</td>
                                <td>
                                    <select id="fechaEva" name="fecha_eva" onchange="setNextDate()">
                                        <option>Seleccione una fecha</option>
                                        @foreach($array as $a)
                                            <option value="{{ $a }}" {{ $a == $controlAdmin->fecha_evaluacion ? 'selected' : '' }}>{{ $a }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select id="fechaRev" name="fecha_rev" style="pointer-events: none">
                                        <option></option>
                                        @foreach($array as $a)
                                            <option value="{{ $a }}" {{ $a == $controlAdmin->fecha_revision ? 'selected' : '' }}>{{ $a }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select id="fechaEnt" name="fecha_entrega" style="pointer-events: none">
                                        <option></option>
                                        @foreach($array as $a)
                                            <option value="{{ $a }}" {{ $a == $controlAdmin->fecha_entrega ? 'selected' : '' }}>{{ $a }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                @if($unidad->numero)
                                    <td>
                                        <button id="btnfechasanteriores" type="button" class="btn btn-secondary" onclick="llenarFechasAnteriores()">Usar Fechas de Unidad Siguiente</button>
                                    </td>
                                @endif
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="fechasIgual();">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif

<script type="text/javascript">
    function setNextDate() {
        var select1 = document.getElementById("fechaEva"); // Select fechaEva
        var select2 = document.getElementById("fechaRev"); // Select fechaRev
        var select3 = document.getElementById("fechaEnt"); // Select fechaEnt

        var index = select1.selectedIndex; // Índice seleccionado en fechaEva
        var optionsLength = select1.options.length; // Número de opciones en la lista (n)

        // Caso 1: Si el índice seleccionado es menor a n-3
        if (index < optionsLength - 3) {
            select2.value = select1.options[index + 1].value; // Índice +1
            select3.value = select1.options[index + 3].value; // Índice +3
        }
        // Caso 2: Si el índice seleccionado es exactamente n-3
        else if (index === optionsLength - 3) {
            select2.value = select1.options[index + 1].value; // Índice +1
            select3.value = select1.options[optionsLength - 1].value; // Último índice
        }
        // Caso 3: Si el índice seleccionado es n-2 o n-1
        else if (index >= optionsLength - 2) {
            select2.value = select1.options[optionsLength - 1].value; // Último índice
            select3.value = select1.options[optionsLength - 1].value; // Último índice
        }
    }

    @if(isset($unidad_anterior))
    function llenarFechasAnteriores() {
        const fechasUnidadPasada = @json($unidad_anterior);

        const nuevaOpcion = document.createElement("option");
        const nuevaOpcion2 = document.createElement("option");
        const nuevaOpcion3 = document.createElement("option");

        //fecha_eva
        nuevaOpcion.value = fechasUnidadPasada.fecha_evaluacion; // Establecer el valor
        nuevaOpcion.textContent = fechasUnidadPasada.fecha_evaluacion; // Establecer el texto visible
        const select = document.getElementById('fechaEva');
        select.appendChild(nuevaOpcion);
        select.value = nuevaOpcion.value;
        select.parentElement.style.pointerEvents = 'none';

        //fecha_rev
        nuevaOpcion2.value = fechasUnidadPasada.fecha_revision; // Establecer el valor
        nuevaOpcion2.textContent = fechasUnidadPasada.fecha_revision; // Establecer el texto visible
        const select2 = document.getElementById('fechaRev');
        select2.appendChild(nuevaOpcion2);
        select2.value = nuevaOpcion2.value;

        //fecha_entrega
        nuevaOpcion3.value = fechasUnidadPasada.fecha_entrega; // Establecer el valor
        nuevaOpcion3.textContent = fechasUnidadPasada.fecha_entrega; // Establecer el texto visible
        const select3 = document.getElementById('fechaEnt');
        select3.appendChild(nuevaOpcion3);
        select3.value = nuevaOpcion3.value;

        const boton = document.getElementById('btnfechasanteriores');
        boton.innerHTML = 'Cancelar';
        boton.setAttribute('onclick', 'cancelarFechas()');
    }

    function cancelarFechas() {
        const select = document.getElementById('fechaEva');
        const select2 = document.getElementById('fechaRev');
        const select3 = document.getElementById('fechaEnt');
        select.removeChild(select.lastChild);
        select2.removeChild(select2.lastChild);
        select3.removeChild(select3.lastChild);
        select.parentElement.style = '';
        const boton = document.getElementById('btnfechasanteriores');
        boton.innerHTML = 'Usar Fechas de Unidad Pasada';
        boton.setAttribute('onclick', 'llenarFechasAnteriores()');
    }

    @endif

    function fechasIgual() {
        var f1 = document.getElementById('fechaEva').selectedIndex;
        var f2 = document.getElementById('fechaRev').selectedIndex;
        var f3 = document.getElementById('fechaEnt').selectedIndex;
        if (f1 === f2 || f2 === f3 || f1 === f3) {
            alert('Se usaron las mismas fechas de la siguiente unidad');
        } else {
            if (this.form.checkValidity()) {
                document.getElementById('form').submit();
            }
        }
    }

    $(document).ready(function () {
        $("#edit_subtema").modal();
    });
</script>

<style>
    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        padding: 0 20px;
        border: none;
        background-color: #f2f2f2;
        cursor: pointer;
    }
</style>
