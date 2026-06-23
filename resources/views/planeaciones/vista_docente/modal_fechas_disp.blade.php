@if(session("temas_doc"))
    @php
        $temas = session()->get("subtema");
        $estrategias = session()->get("estrategias");
        $productos = session()->get("productos");
        $eventos = session()->get("eventos");
        $fechas_no_laborales = session()->get("fechas_no_laborales");
        $fechas_sesion = session()->get("fechas_sesion");
        $sub_sesion = session()->get("sub_sesion");
        $eventos_sesion = session()->get("eventos_sesion");
        $fechas_evaluacion = session()->get("fecha_eva_no");
        $fechas_semestre = array();
        $fechas_no_disp = array();

                /*
         * IDs ya planeados preparados desde PlaneacionController@editPlanea.
         * Se leen de sesión para evitar consultas directas desde el Blade.
         */
        $idsSubtemasYaPlaneados = session()->get('idsSubtemasYaPlaneados', []);
        $idsEventosYaPlaneados = session()->get('idsEventosYaPlaneados', []);
        $idsEstrategiasYaPlaneadas = session()->get('idsEstrategiasYaPlaneadas', []);
        $idsProductosYaPlaneados = session()->get('idsProductosYaPlaneados', []);

        $idsSubtemasYaPlaneados = is_array($idsSubtemasYaPlaneados) ? $idsSubtemasYaPlaneados : [];
        $idsEventosYaPlaneados = is_array($idsEventosYaPlaneados) ? $idsEventosYaPlaneados : [];
        $idsEstrategiasYaPlaneadas = is_array($idsEstrategiasYaPlaneadas) ? $idsEstrategiasYaPlaneadas : [];
        $idsProductosYaPlaneados = is_array($idsProductosYaPlaneados) ? $idsProductosYaPlaneados : [];
        foreach ($fechas_no_laborales as $key => $value) {
            array_push($fechas_semestre, $value);
        }

        foreach ($fechas_sesion as $key => $fechas_de_ses) {
            foreach($fechas_de_ses as $value){
                array_push($fechas_no_disp, $value->fecha_sesion);
            }
        }

        foreach($fechas_evaluacion as $f) {
            if($f->habilitado != 1 ) {
                array_push($fechas_no_disp, $f->fecha_evaluacion);
                array_push($fechas_no_disp, $f->fecha_revision);
            }

            if($f->habilitado == 1) {
                foreach($fechas_sesion as $fechas_de_se){
                    foreach ($fechas_de_se as $fecha_s) {
                        if($fecha_s->fecha_sesion == $f->fecha_evaluacion) {
                            array_push($fechas_no_disp, $f->fecha_evaluacion);
                        }

                        if($fecha_s->fecha_sesion == $f->fecha_revision) {
                            array_push($fechas_no_disp, $f->fecha_revision);
                        }
                    }
                }
            }
        }

        $array = array_diff($fechas_semestre, $fechas_no_disp);
        $numero_ses = count($fechas_no_disp) + 1;
    @endphp

    <style>
        .checklist-section {
            transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
            border-radius: 8px;
        }

        .checklist-section.checklist-section-selected {
            background-color: #eaf7ea !important;
            border: 1px solid #8fd19e !important;
            box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.08);
        }

        .checklist-row {
            transition: background-color 0.2s ease;
            cursor: pointer;
        }

        .checklist-row input[type="checkbox"] {
            cursor: pointer;
        }

        .checklist-row-used td {
            background-color: #eeeeee !important;
        }

        .checklist-row-used label {
            font-weight: 600;
            color: #6c757d;
        }

        .checklist-row-used .badge-ya-usado {
            display: inline-block;
        }

        .checklist-row.checklist-row-selected td {
            background-color: #d4edda !important;
        }

        .checklist-row.checklist-row-selected label {
            font-weight: 700;
            color: #155724;
        }

        .tipo-sesion-checklist {
            padding: 12px;
            border-radius: 8px;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .tipo-sesion-checklist.checklist-section-selected {
            background-color: #d4edda !important;
            border: 1px solid #8fd19e;
        }

        .checklist-status {
            display: none;
            margin-left: 8px;
            padding: 3px 8px;
            background-color: #28a745;
            color: #fff;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .checklist-section-selected .checklist-status {
            display: inline-block;
        }

        .badge-ya-usado {
            display: none;
            margin-left: 8px;
            padding: 3px 8px;
            background-color: #6c757d;
            color: white;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
    </style>

    <div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <form id="formAgregarSesion"
                  method="POST"
                  action="{{ route('planeacion.store')}}"
                  role="form"
                  enctype="multipart/form-data">
                            @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Temario</h5>
                    </div>

                    <div class="modal-body">
                        <div>
                            <div>
                                <div>
                                    <div>
                                        <select name="fecha"
                                                id="select"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title="Seleccione una fecha del calendario">
                                            @foreach($array as $a)
                                                <option value="{{$a}}">{{$a}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <input type="number" name="numeroSesion" value="{{$numero_ses}}" hidden>
                                    </div>

                                    <div class="accordion" id="accordionExample1">
                                        @foreach($temas as $tema)
                                            <input type="hidden" name="id_unidad" value="{{ $tema[0]->id_unidad }}">
                                            <input type="hidden" name="id_encabezado" value="{{ $id_encabezado }}">
                                            <input type="hidden" name="id_temario" value="{{ $datos_materia_docente[0]->id_temario }}">
                                            <input type="hidden" name="grupo" value="{{ $planEncabezado[0]->grupo }}">

                                            <div class="accordion-item checklist-section">
                                                <div class="card-header" id="headingOne1">
                                                    <h5>
                                                        <button class="btn"
                                                                style="width:100%; text-align:left;"
                                                                type="button"
                                                                data-toggle="collapse"
                                                                data-target="#collapseUnidad"
                                                                aria-expanded="true"
                                                                aria-controls="collapseUnidad">
                                                            Temas de la unidad: {{ $tema[0]->nombre }}
                                                            <span class="checklist-status">Seleccionado</span>
                                                        </button>
                                                    </h5>
                                                </div>

                                                <div id="collapseUnidad"
                                                     class="accordion-collapse collapse"
                                                     aria-labelledby="headingOne1"
                                                     data-parent="#accordionExample1">
                                                    <div class="accordion-body">
                                                        <input type="text"
                                                               id="unidadSearch"
                                                               placeholder="Buscar temas y eventos..."
                                                               onkeyup="searchUnidad()"
                                                               style="margin-bottom:15px; padding:5px; width:100%;"/>

                                                        <div class="card shadow mb-4 checklist-section">
                                                            <table class="table">
                                                                <thead>
                                                                <tr>
                                                                    <th width="90%">
                                                                        Tema
                                                                        <span class="checklist-status">Seleccionado</span>
                                                                    </th>
                                                                    <th>Seleccionar</th>
                                                                </tr>
                                                                </thead>

                                                                <tbody>
                                                                @foreach($tema['unidades'] as $subte)
                                                                    @php
                                                                        $subtemaYaUsado =
                                                                            (isset($subte->select) && $subte->select)
                                                                            || isset($idsSubtemasYaPlaneados[(int) $subte->id_subtema]);

                                                                        $estiloSubtemaYaUsado = $subtemaYaUsado
                                                                            ? 'background-color:#eeeeee !important;'
                                                                            : '';
                                                                    @endphp

                                                                    <tr class="checklist-row {{ $subtemaYaUsado ? 'checklist-row-used' : '' }}">
                                                                        <td class="unidad" style="{{ $estiloSubtemaYaUsado }}">
                                                                            <label for="subtema{{ $subte->id_subtema }}">
                                                                                {{ $subte->descripcion }}
                                                                            </label>

                                                                            @if($subtemaYaUsado)
                                                                                <span class="badge-ya-usado">Ya planeado</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="form-group" style="text-align:center; {{ $estiloSubtemaYaUsado }}">
                                                                            <input type="checkbox"
                                                                                   class="js-checklist-input"
                                                                                   id="subtema{{ $subte->id_subtema }}"
                                                                                   name="subtemaSelected[]"
                                                                                   value="{{ $subte->id_subtema }}">
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                        <div class="card shadow mb-4 checklist-section">
                                                            <table class="table">
                                                                <thead>
                                                                <tr>
                                                                    <th width="90%">
                                                                        Eventos
                                                                        <span class="checklist-status">Seleccionado</span>
                                                                    </th>
                                                                    <th>Seleccionar</th>
                                                                </tr>
                                                                </thead>

                                                                <tbody>
                                                                @foreach($eventos as $evento)
                                                                    @php
                                                                        $eventoYaUsado =
                                                                            (isset($evento->select) && $evento->select)
                                                                            || isset($idsEventosYaPlaneados[(int) $evento->id_evento]);

                                                                        $estiloEventoYaUsado = $eventoYaUsado
                                                                            ? 'background-color:#eeeeee !important;'
                                                                            : '';
                                                                    @endphp

                                                                    <tr class="checklist-row {{ $eventoYaUsado ? 'checklist-row-used' : '' }}">
                                                                        <td class="unidad" style="{{ $estiloEventoYaUsado }}">
                                                                            <label for="evento{{ $evento->id_evento }}">
                                                                                {{ $evento->descripcion }}
                                                                            </label>

                                                                            @if($eventoYaUsado)
                                                                                <span class="badge-ya-usado">Ya planeado</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="form-group" style="text-align:center; {{ $estiloEventoYaUsado }}">
                                                                            <input type="checkbox"
                                                                                   class="js-checklist-input"
                                                                                   id="evento{{ $evento->id_evento }}"
                                                                                   name="eventoSelected[]"
                                                                                   value="{{ $evento->id_evento }}">
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div>
                                    <div class="accordion" id="accordionExample2">
                                        <div class="accordion-item checklist-section">
                                            <div class="card-header" id="headingOne2">
                                                <h5>
                                                    <button style="width: 100%; text-align: left;"
                                                            class="btn"
                                                            type="button"
                                                            data-toggle="collapse"
                                                            data-target="#collapseEstrategias"
                                                            aria-expanded="true"
                                                            aria-controls="collapseOne">
                                                        Estrategias
                                                        <span class="checklist-status">Seleccionado</span>
                                                    </button>
                                                </h5>
                                            </div>

                                            <div id="collapseEstrategias"
                                                 class="accordion-collapse collapse"
                                                 aria-labelledby="headingOne2"
                                                 data-parent="#accordionExample2">
                                                <div class="accordion-body">
                                                    <div class="card shadow mb-4 checklist-section">
                                                        <input type="text"
                                                               id="estrategiaSearch"
                                                               placeholder="Buscar estrategias..."
                                                               onkeyup="searchEstrategia()"
                                                               style="margin-bottom: 15px; padding: 5px; width: 100%;">

                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th width="90%">
                                                                    Estrategia
                                                                    <span class="checklist-status">Seleccionado</span>
                                                                </th>
                                                                <th style="text-align: center;">Seleccionar</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody id="estrategiasTable">
                                                            @foreach($estrategias as $estrategia)
                                                                @php
                                                                    $estrategiaYaUsada =
                                                                        (isset($estrategia->select) && $estrategia->select)
                                                                        || isset($idsEstrategiasYaPlaneadas[(int) $estrategia->id_estrategia]);

                                                                    $estiloEstrategiaYaUsada = $estrategiaYaUsada
                                                                        ? 'background-color:#eeeeee !important;'
                                                                        : '';
                                                                @endphp

                                                                <tr class="checklist-row {{ $estrategiaYaUsada ? 'checklist-row-used' : '' }}">
                                                                    <td width="90%" class="estrategia" style="{{ $estiloEstrategiaYaUsada }}">
                                                                        <label for="estrategia{{$estrategia->id_estrategia}}">
                                                                            {{$estrategia->estrategias}}
                                                                        </label>

                                                                        @if($estrategiaYaUsada)
                                                                            <span class="badge-ya-usado">Ya planeado</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="form-group" style="text-align: center; {{ $estiloEstrategiaYaUsada }}">
                                                                        <input type="checkbox"
                                                                               class="js-checklist-input"
                                                                               id="estrategia{{$estrategia->id_estrategia}}"
                                                                               name="estrategiaSelected[]"
                                                                               value="{{$estrategia->id_estrategia}}">
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="accordion" id="accordionExample3">
                                        <div class="accordion-item checklist-section">
                                            <div class="card-header"
                                                 id="headingOne3"
                                                 data-toggle="collapse"
                                                 data-target="#collapseProductos1"
                                                 aria-expanded="true"
                                                 aria-controls="collapseOne">
                                                <h5>
                                                    <button class="btn" type="button">
                                                        Productos
                                                        <span class="checklist-status">Seleccionado</span>
                                                    </button>
                                                </h5>
                                            </div>

                                            <div id="collapseProductos1"
                                                 class="accordion-collapse collapse"
                                                 aria-labelledby="headingOne3"
                                                 data-parent="#accordionExample3">
                                                <div class="accordion-body">
                                                    <div class="card shadow mb-4 checklist-section">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th width="90%">
                                                                    Producto
                                                                    <span class="checklist-status">Seleccionado</span>
                                                                </th>
                                                                <th>Seleccionar</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody id="factorTable">
                                                            <tr>
                                                                <td colspan="2">
                                                                    <input type="text"
                                                                           id="factorSearch"
                                                                           placeholder="Buscar productos..."
                                                                           onkeyup="searchFactor()"
                                                                           style="margin-bottom: 15px; padding: 5px; width: 100%;">
                                                                </td>
                                                            </tr>

                                                            @php
                                                                $currentEje = null;
                                                            @endphp

                                                            @foreach($productos as $producto)
                                                                @if($producto->eje && $producto->eje->descripcion !== $currentEje)
                                                                    @php
                                                                        $currentEje = $producto->eje->descripcion;
                                                                    @endphp
                                                                    <tr>
                                                                        <td colspan="2" style="text-align: center">
                                                                            <strong>{{ $producto->eje->descripcion }}</strong>
                                                                        </td>
                                                                    </tr>
                                                                @endif

                                                                @php
                                                                    $productoYaUsado =
                                                                        (isset($producto->select) && $producto->select)
                                                                        || isset($idsProductosYaPlaneados[(int) $producto->id_factor]);
                                                                    $estiloProductoYaUsado = $productoYaUsado
                                                                        ? 'background-color:#eeeeee !important;'
                                                                        : '';
                                                                @endphp

                                                                <tr class="checklist-row {{ $productoYaUsado ? 'checklist-row-used' : '' }}">
                                                                    <td width="90%" class="factor" style="{{ $estiloProductoYaUsado }}">
                                                                        <label for="producto{{ $producto->id_factor }}">
                                                                            {{ $producto->desc_factor }}
                                                                        </label>

                                                                        @if($productoYaUsado)
                                                                            <span class="badge-ya-usado">Ya planeado</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="form-group" style="text-align: center; {{ $estiloProductoYaUsado }}" required>
                                                                        <input id="producto{{ $producto->id_factor }}"
                                                                               class="js-checklist-input"
                                                                               type="checkbox"
                                                                               name="productoSelected[]"
                                                                               value="{{ $producto->id_factor }}">
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group tipo-sesion-checklist checklist-section">
                                    <p>
                                        Seleccione el tipo de sesion:
                                        <span class="checklist-status">Seleccionado</span>
                                    </p>

                                    <input id="hora_teorica"
                                           type="checkbox"
                                           class="js-checklist-input"
                                           name="tipoDeHora[]"
                                           value="1">
                                    <label for="hora_teorica"> Teórica</label>

                                    <input id="hora_practica"
                                           type="checkbox"
                                           class="js-checklist-input"
                                           name="tipoDeHora[]"
                                           value="2">
                                    <label for="hora_practica"> Práctica</label>
                                </div>

                                <div class="form-group">
                                    <input type="text"
                                           name="id_temario"
                                           value="{{$datos_materia_docente[0]->id_temario}}"
                                           hidden>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Guardar</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push("scripts")
        <script type="text/javascript">
            (function () {
                function actualizarFila(input) {
                    const inputJq = $(input);
                    const row = inputJq.closest('tr.checklist-row');

                    if (row.length) {
                        if (inputJq.is(':checked')) {
                            row.addClass('checklist-row-selected');
                        } else {
                            row.removeClass('checklist-row-selected');
                        }
                    }
                }

                function actualizarSeccionesPadre(input) {
                    $(input).parents('.checklist-section').each(function () {
                        const section = $(this);
                        const tieneSeleccion = section.find('.js-checklist-input:checked').length > 0;

                        if (tieneSeleccion) {
                            section.addClass('checklist-section-selected');
                        } else {
                            section.removeClass('checklist-section-selected');
                        }
                    });
                }

                function actualizarChecklistInicial() {
                    const modal = $('#unidad_subtema');

                    modal.find('.js-checklist-input:checked').each(function () {
                        actualizarFila(this);
                    });

                    modal.find('.checklist-section').has('.js-checklist-input:checked')
                        .addClass('checklist-section-selected');
                }

                $(document).ready(function () {
                    $('#unidad_subtema').modal('show');
                    $('#unidad_subtema [data-toggle="tooltip"]').tooltip();
                    actualizarChecklistInicial();
                });
                $(document).on('click', '#unidad_subtema tr.checklist-row', function (event) {
                    /*
                     * Permite seleccionar la fila completa sin alterar la lógica del checkbox.
                     * Si el usuario da clic directamente en el checkbox o en el label,
                     * se deja que el comportamiento normal del navegador actúe.
                     */
                    if ($(event.target).is('input, label, button, a, select, textarea')) {
                        return;
                    }

                    const checkbox = $(this).find('.js-checklist-input').first();

                    if (!checkbox.length || checkbox.prop('disabled')) {
                        return;
                    }

                    checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
                });
                $(document).on('change', '#unidad_subtema .js-checklist-input', function () {
                    actualizarFila(this);
                    actualizarSeccionesPadre(this);
                });

                window.searchFactor = function () {
                    const input = document.getElementById('factorSearch');

                    if (!input) {
                        return;
                    }

                    const q = input.value.toLowerCase().trim();
                    const rows = document.querySelectorAll('#factorTable tr');

                    rows.forEach(row => {
                        const factor = row.querySelector('.factor');

                        if (factor) {
                            const text = factor.textContent.toLowerCase();
                            row.style.display = text.includes(q) ? '' : 'none';
                        }
                    });
                };

                window.searchEstrategia = function () {
                    const input = document.getElementById('estrategiaSearch');

                    if (!input) {
                        return;
                    }

                    const q = input.value.toLowerCase().trim();
                    const rows = document.querySelectorAll('#estrategiasTable tr');

                    rows.forEach(row => {
                        const cell = row.querySelector('.estrategia');

                        if (cell) {
                            const text = cell.textContent.toLowerCase();
                            row.style.display = text.includes(q) ? '' : 'none';
                        }
                    });
                };
                $(document).on('submit', '#formAgregarSesion', function (event) {
                    const estrategiasSeleccionadas = $(this).find('input[name="estrategiaSelected[]"]:checked').length;
                    const productosSeleccionados = $(this).find('input[name="productoSelected[]"]:checked').length;

                    let advertencias = [];

                    if (estrategiasSeleccionadas === 0) {
                        advertencias.push('la estrategia');
                    }

                    if (productosSeleccionados === 0) {
                        advertencias.push('el producto');
                    }

                    if (advertencias.length > 0) {
                        const mensaje = 'Está dejando vacío ' + advertencias.join(' y ') +
                            '.\n\nLa sesión sí se guardará, pero quedará incompleta en ese apartado.\n\n¿Desea continuar?';

                        if (!confirm(mensaje)) {
                            event.preventDefault();
                            return false;
                        }
                    }
                });
                window.searchUnidad = function () {
                    const input = document.getElementById('unidadSearch');

                    if (!input) {
                        return;
                    }

                    const q = input.value.toLowerCase().trim();
                    const rows = document.querySelectorAll('#collapseUnidad tbody tr');

                    rows.forEach(row => {
                        const cell = row.querySelector('.unidad');

                        if (cell) {
                            const text = cell.textContent.toLowerCase();
                            row.style.display = text.includes(q) ? '' : 'none';
                        }
                    });
                };
            })();
        </script>
    @endpush
@endif

@include("planeaciones.plan-subtemas.edit")
@include("planeaciones.plan-estrategia.create")
