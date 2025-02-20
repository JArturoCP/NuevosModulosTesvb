@if(session("fecha_eva"))
    @php
        $id_unidad = session()->get("id_unidad");
        $grupo = session()->get("grupo");
        $fechas_dispo = session()->get("fechas_disp");
        $fechas_no = session()->get("fechas_no_disp");
        $fecha_evaluacion_no_disp = session()->get("fecha_evaluacion_no_disp");
        $unidad = session()->get("unidad");
        $fechas_semestre = [];
        $fechas_no_disp = [];
        $unidad_anterior = session()->get("unidad_anterior");



        foreach ($fechas_dispo as $value) {
            $fechas_semestre[] = $value;
        }

        foreach ($fechas_no as $fechas_de_ses) {
            foreach ($fechas_de_ses as $value) {
                $fechas_no_disp[] = $value->fecha_sesion;
            }
        }

        foreach ($fecha_evaluacion_no_disp as $f) {
                $fechas_no_disp[] = $f->fecha_evaluacion;
                $fechas_no_disp[] = $f->fecha_revision;
        }

        $fechas_evaluacion = array_diff($fechas_semestre, $fechas_no_disp);
    @endphp

    <div class="modal fade bd-example-modal-lg" id="FechaEva" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <form method="POST" action="{{ route('ControlAdmin.store') }}" role="form" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                        <input type="hidden" name="id_unidad" value="{{ $id_unidad }}">
                        <input type="hidden" name="grupo" value="{{ $grupo }}">
                        <input type="hidden" name="id_encabezado" value="{{ $planEncabezado[0]->id_encabezado }}">
                        <table class="table" style="table-layout: fixed;">
                            <thead>
                            <tr>
                                <th colspan="5" style="text-align: center;">Fecha Evaluación  {{$unidad->numero}}</th>
                            </tr>
                            <tr>
                                <th>Unidad</th>
                                <th>Fecha de evaluación</th>
                                <th>Fecha de Revisión de la evaluación</th>
                                <th>Fecha de Entrega Servicios Escolares</th>
                                @if($unidad->numero)
                                    <th>Acciones</th>
                                @endif
                            </tr>
                            <input type="hidden" name="grupo" value="{{ $grupo }}">
                            </thead>
                            <tbody>
                            <tr>
                                <td>{{ $unidad->numero }}.- {{ $unidad->nombre }}</td>
                                <td>
                                    <select id="fechaEva" name="fecha_eva" onchange="setNextDate()">
                                        <option value="">Seleccione una fecha</option>
                                        @foreach($fechas_evaluacion as $a)
                                            <option value="{{ $a }}">{{ $a }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select id="fechaRev" name="fecha_rev" style="pointer-events: none">
                                        <option value="">Seleccione una fecha</option>
                                        @foreach($fechas_evaluacion as $a)
                                            <option value="{{ $a }}">{{ $a }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select id="fechaEnt" name="fecha_entrega" style="pointer-events: none">
                                        <option value="">Seleccione una fecha</option>
                                        @foreach($fechas_evaluacion as $a)
                                            <option value="{{ $a }}">{{ $a }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                @if($unidad->numero )
                                    <td>
                                        <button id="btnfechasanteriores" type="button" class="btn btn-secondary" onclick="llenarFechasAnteriores()">Compartir fecha con otra unidad</button>
                                    </td>
                                @endif
                            </tr>
                            </tbody>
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
        console.log(fechasUnidadPasada);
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
        boton.innerHTML = 'Compartir fecha con otra unidad';
        boton.setAttribute('onclick', 'llenarFechasAnteriores()');
    }

    @endif

    function fechasIgual() {
        const f1 = document.getElementById('fechaEva').value;
        const f2 = document.getElementById('fechaRev').value;
        const f3 = document.getElementById('fechaEnt').value;
    }

    document.addEventListener('DOMContentLoaded', function () {
        $("#FechaEva").modal();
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
