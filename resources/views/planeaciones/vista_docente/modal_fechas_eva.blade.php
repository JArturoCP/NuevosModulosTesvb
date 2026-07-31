@if(session("fecha_eva"))
    @php
        $id_unidad = session()->get("id_unidad");
        $grupo = session()->get("grupo");
        $fechas_dispo = session()->get("fechas_disp", []);
        $fechas_no = session()->get("fechas_no_disp", []);
        $fecha_evaluacion_no_disp = session()->get("fecha_evaluacion_no_disp", []);
        $unidad = session()->get("unidad");
        $fechas_semestre = [];
        $fechas_no_disp = [];
        $unidad_anterior = session()->get("unidad_anterior", []);

        if (!$unidad && $id_unidad) {
            $unidad = \App\Models\Planeaciones\PlanUnidade::find($id_unidad);
        }

        if (!$unidad) {
            $unidad = (object) [
                'numero' => '',
                'nombre' => 'Unidad no disponible',
            ];
        }

        if (!is_iterable($fechas_dispo)) {
            $fechas_dispo = [];
        }

        if (!is_iterable($fechas_no)) {
            $fechas_no = [];
        }

        if (!is_iterable($fecha_evaluacion_no_disp)) {
            $fecha_evaluacion_no_disp = [];
        }

        foreach ($fechas_dispo as $value) {
            $fechas_semestre[] = $value;
        }

        foreach ($fechas_no as $fechas_de_ses) {
            if (!is_iterable($fechas_de_ses)) {
                continue;
            }

            foreach ($fechas_de_ses as $value) {
                if (isset($value->fecha_sesion)) {
                    $fechas_no_disp[] = $value->fecha_sesion;
                }
            }
        }

        foreach ($fecha_evaluacion_no_disp as $f) {
            if (isset($f->fecha_evaluacion)) {
                $fechas_no_disp[] = $f->fecha_evaluacion;
            }

            if (isset($f->fecha_revision)) {
                $fechas_no_disp[] = $f->fecha_revision;
            }
        }

        $fechas_evaluacion = array_diff($fechas_semestre, $fechas_no_disp);
    @endphp

    <div class="modal fade bd-example-modal-lg" id="FechaEva" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <form method="POST" action="{{ route('ControlAdmin.store') }}" role="form" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                        @php
                            $erroresControlAdmin = $errors->getBag('control_admin');
                        @endphp

                        @if(session('error_control_admin') || $erroresControlAdmin->any())
                            <div class="alert alert-warning" style="font-size: 15px; line-height: 1.5; margin-bottom: 15px;">
                                <strong>No hay fecha disponible para compartir.</strong><br>
                                {{ session('mensaje_control_admin') ?: 'Para usar esta opción, primero registre la evaluación en la unidad posterior; después regrese a esta unidad y utilice el botón Compartir fecha con otra unidad.' }}
                            </div>
                        @endif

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
                                        <button id="btnfechasanteriores" type="button" class="btn btn-secondary" onclick="llenarFechasAnterioresControlAdmin('FechaEva')">Compartir fecha con otra unidad</button>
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

    function obtenerFechaCompartidaControlAdmin() {
        return @json($unidad_anterior ?? []);
    }

    function fechasCompartidasValidasControlAdmin(fechasUnidadPosterior) {
        return fechasUnidadPosterior
            && fechasUnidadPosterior.fecha_evaluacion
            && fechasUnidadPosterior.fecha_revision
            && fechasUnidadPosterior.fecha_entrega;
    }

    function llenarFechasAnterioresControlAdmin(modalId) {
        const fechasUnidadPosterior = obtenerFechaCompartidaControlAdmin();

        if (!fechasCompartidasValidasControlAdmin(fechasUnidadPosterior)) {
            alert('No hay una fecha disponible para compartir con otra unidad. Para usar esta opción, primero registre la evaluación en la unidad posterior; después regrese a esta unidad y utilice el botón Compartir fecha con otra unidad.');
            return;
        }

        const modal = document.getElementById(modalId) || document;
        const select = modal.querySelector('#fechaEva');
        const select2 = modal.querySelector('#fechaRev');
        const select3 = modal.querySelector('#fechaEnt');
        const boton = modal.querySelector('#btnfechasanteriores');

        if (!select || !select2 || !select3 || !boton) {
            alert('No fue posible cargar las fechas compartidas. Cierre el modal e intente nuevamente.');
            return;
        }

        agregarOpcionCompartidaControlAdmin(select, fechasUnidadPosterior.fecha_evaluacion);
        agregarOpcionCompartidaControlAdmin(select2, fechasUnidadPosterior.fecha_revision);
        agregarOpcionCompartidaControlAdmin(select3, fechasUnidadPosterior.fecha_entrega);

        select.parentElement.style.pointerEvents = 'none';
        boton.innerHTML = 'Cancelar';
        boton.setAttribute('onclick', "cancelarFechasControlAdmin('" + modalId + "')");
    }

    function agregarOpcionCompartidaControlAdmin(select, fecha) {
        let opcion = Array.from(select.options).find(function (item) {
            return item.value === fecha;
        });

        if (!opcion) {
            opcion = document.createElement('option');
            opcion.value = fecha;
            opcion.textContent = fecha;
            opcion.setAttribute('data-compartida', '1');
            select.appendChild(opcion);
        }

        select.value = fecha;
    }

    function cancelarFechasControlAdmin(modalId) {
        const modal = document.getElementById(modalId) || document;
        const select = modal.querySelector('#fechaEva');
        const select2 = modal.querySelector('#fechaRev');
        const select3 = modal.querySelector('#fechaEnt');
        const boton = modal.querySelector('#btnfechasanteriores');

        [select, select2, select3].forEach(function (elemento) {
            if (!elemento) {
                return;
            }

            Array.from(elemento.querySelectorAll('option[data-compartida="1"]')).forEach(function (opcion) {
                opcion.remove();
            });

            elemento.value = '';
        });

        if (select && select.parentElement) {
            select.parentElement.style = '';
        }

        if (boton) {
            boton.innerHTML = 'Compartir fecha con otra unidad';
            boton.setAttribute('onclick', "llenarFechasAnterioresControlAdmin('" + modalId + "')");
        }
    }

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
