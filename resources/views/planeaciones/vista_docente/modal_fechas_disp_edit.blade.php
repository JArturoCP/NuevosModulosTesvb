@if(session("hola"))
    @php
        $temas = session()->get("subtema");
        $estrategias = session()->get("estrategias");
        $productos = session()->get("productos");
        $eventos = session()->get("eventos");
        $eventos_sesion = session()->get("eventos_sesion");
        $id_unidad = session()->get("id_unidad");
        $id_secuencia = session()->get("id_secuencia");
    @endphp
    <div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <form method="POST"
                action="{{ route('actualizarSesion', [
                          $datos_materia_docente[0]->id_temario,
                          $planEncabezado[0]->grupo,
                          $planEncabezado[0]->id_encabezado,
                      ]) }}">
                @csrf
                @method('PATCH')
                <input type="number" name="id_unidad" value="{{$id_unidad}}" hidden>
                <input type="number" name="id_secuencia" value="{{$id_secuencia}}" hidden>

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Temario</h5>
                    </div>
                    <div class="modal-body">
                        <div>
                            <div>
                                <div>
                                    <div>
                                    </div>

                                    <div>
                                    </div>
                                    <div class="accordion" id="accordionExample1">
                                        @foreach($temas as $tema)
                                            <input type="hidden" name="id_unidad"    value="{{ $tema[0]->id_unidad }}">
                                            <input type="hidden" name="id_encabezado" value="{{ $planEncabezado[0]->id_encabezado }}">
                                            <input type="hidden" name="id_temario"    value="{{ $datos_materia_docente[0]->id_temario }}">
                                            <input type="hidden" name="grupo"         value="{{ $planEncabezado[0]->grupo }}">

                                            <div class="accordion-item">
                                                <div class="card-header" id="headingOne1">
                                                    <h5>
                                                        <button class="btn" style="width:100%; text-align:left;" type="button" data-toggle="collapse" data-target="#collapseUnidad" aria-expanded="true" aria-controls="collapseUnidad">
                                                            Temas de la unidad: {{ $tema[0]->nombre }}
                                                        </button>
                                                    </h5>
                                                </div>

                                                <div id="collapseUnidad" class="accordion-collapse collapse" aria-labelledby="headingOne1" data-parent="#accordionExample1">
                                                    <div class="accordion-body">
                                                        <input
                                                            type="text"
                                                            id="unidadSearch"
                                                            placeholder="Buscar temas y eventos..."
                                                            onkeyup="searchUnidad()"
                                                            style="margin-bottom:15px; padding:5px; width:100%;"/>
                                                        <div class="card shadow mb-4">
                                                            <table class="table">
                                                                <thead>
                                                                <tr>
                                                                    <th width="90%">Tema</th>
                                                                    <th>Seleccionar</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @foreach($tema['unidades'] as $subte)
                                                                    <tr>
                                                                        <td class="unidad" style="{{ $subte->select ? 'background-color:#eeeeee' : '' }}">
                                                                            <label for="subtema{{ $subte->id_subtema }}">
                                                                                {{ $subte->descripcion }}
                                                                            </label>
                                                                        </td>
                                                                        <td class="form-group" style="text-align:center;">
                                                                            <input
                                                                                type="checkbox"
                                                                                name="subtemaSelected[]"
                                                                                value="{{ $subte->id_subtema }}"
                                                                                {{ in_array($subte->id_subtema, session('idsSub', [])) ? 'checked' : '' }}>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="card shadow mb-4">
                                                            <table class="table">
                                                                <thead>
                                                                <tr>
                                                                    <th width="90%">Eventos</th>
                                                                    <th>Seleccionar</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                @foreach($eventos as $evento)
                                                                    <tr>
                                                                        <td class="unidad" style="{{ $evento->select ? 'background-color:#eeeeee' : '' }}">
                                                                            <label for="evento{{ $evento->id_evento }}">
                                                                                {{ $evento->descripcion }}
                                                                            </label>
                                                                        </td>
                                                                        <td class="form-group" style="text-align:center;">
                                                                            <input
                                                                                type="checkbox"
                                                                                name="eventoSelected[]"
                                                                                value="{{ $evento->id_evento }}"
                                                                                {{ in_array($evento->id_evento, session('idsEven', [])) ? 'checked' : '' }}>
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
                                    <div class="accordion" id="accordionExample2" class="nav-link collapsed">
                                        <div class="accordion-item">
                                            <div class="card-header" id="headingOne2">
                                                <h5>
                                                    <button style="width: 100%; text-align: left;"class="btn" type="button" data-toggle="collapse" data-target="#collapseEstrategias" aria-expanded="true" aria-controls="collapseOne">
                                                        Estrategias
                                                    </button>
                                                </h5>
                                            </div>
                                            <div id="collapseEstrategias" class="accordion-collapse collapse" aria-labelledby="headingOne2"
                                                 data-parent="#accordionExample2">
                                                <div class="accordion-body">
                                                    <div class="card shadow mb-4">
                                                        <input type="text" id="estrategiaSearch" placeholder="Buscar estrategias..." onkeyup="searchEstrategia()" style="margin-bottom: 15px; padding: 5px; width: 100%;">

                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th width="90%">Estrategia</th>
                                                                <th style="text-align: center;">Seleccionar</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody id="estrategiasTable">
                                                            @foreach($estrategias as $estrategia)
                                                                <tr>
                                                                    <td width="90%" class="estrategia">
                                                                        <label for="estrategia{{$estrategia->id_estrategia}}">
                                                                            {{$estrategia->estrategias}}
                                                                        </label>
                                                                    </td>
                                                                    <td class="form-group" style="text-align: center;">
                                                                        <input
                                                                            type="checkbox"
                                                                            name="estrategiaSelected[]"
                                                                            value="{{ $estrategia->id_estrategia }}"
                                                                            {{ in_array($estrategia->id_estrategia, session('idsEstr', [])) ? 'checked' : '' }}>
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
                                    <div class="accordion" id="accordionExample3" class="nav-link collapsed">
                                        <div class="accordion-item">
                                            <div class="card-header" id="headingOne3" data-toggle="collapse" data-target="#collapseProductos1" aria-expanded="true" aria-controls="collapseOne">
                                                <h5>
                                                    <button class="btn" type="button">
                                                        Productos
                                                    </button>
                                                </h5>
                                            </div>
                                            <div  id="collapseProductos1" class="accordion-collapse collapse" aria-labelledby="headingOne3"
                                                  data-parent="#accordionExample3">
                                                <div class="accordion-body">
                                                    <div class="card shadow mb-4">
                                                        <table class="table">
                                                            <thead>
                                                            <tr>
                                                                <th width="90%">Producto</th>
                                                                <th>Seleccionar</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody id="factorTable">
                                                            <input type="text" id="factorSearch" placeholder="Buscar productos..." onkeyup="searchFactor()" style="margin-bottom: 15px; padding: 5px; width: 100%;">
                                                            @php
                                                                $currentEje = null;
                                                            @endphp

                                                            @foreach($productos as $producto)
                                                                @if($producto->eje && $producto->eje->descripcion !== $currentEje)
                                                                    @php
                                                                        $currentEje = $producto->eje->descripcion;
                                                                    @endphp
                                                                    <tr>
                                                                        <td colspan="2" style="text-align: center"><strong>{{ $producto->eje->descripcion }}</strong></td>
                                                                    </tr>
                                                                @endif
                                                                <tr>
                                                                    <td width="90%" class="factor"><label for="producto{{ $producto->id_factor }}">{{ $producto->desc_factor }}</label></td>
                                                                    <td class="form-group" style="text-align: center;" required>
                                                                        <input
                                                                            type="checkbox"
                                                                            name="productoSelected[]"
                                                                            value="{{ $producto->id_factor }}"
                                                                            {{ in_array($producto->id_factor, session('idsProd', [])) ? 'checked' : '' }}>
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
                                <div class="form-group">
                                    <p>Seleccione el tipo de sesion:</p>

                                    <input id="hora_teorica"
                                           type="checkbox"
                                           name="tipoDeHora[]"
                                           value="1"
                                        {{ session('hora_teo') ? 'checked' : '' }}>
                                    <label for="hora_teorica"> Teórica</label>

                                    <input id="hora_practica"
                                           type="checkbox"
                                           name="tipoDeHora[]"
                                           value="2"
                                        {{ session('hora_prac') ? 'checked' : '' }}>
                                    <label for="hora_practica"> Práctica</label>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="id_temario"  value="{{$datos_materia_docente[0]->id_temario}}" hidden>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Actualizar</button>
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
            $(document).ready(function (){
                $("#unidad_subtema").modal();
                $('[data-toggle="tooltip"]').tooltip();
            });

            function searchFactor() {
                let input = document.getElementById('factorSearch').value.toLowerCase();
                let rows = document.querySelectorAll('#factorTable tr');

                rows.forEach(row => {
                    let factor = row.querySelector('.factor');
                    if (factor) {
                        let text = factor.textContent.toLowerCase();
                        row.style.display = text.includes(input) ? '' : 'none';
                    }
                });
            }

            function searchEstrategia() {
                let input = document.getElementById('estrategiaSearch').value.toLowerCase();
                let rows = document.querySelectorAll('#estrategiasTable tr');

                rows.forEach(row => {
                    let cell = row.querySelector('.estrategia');
                    if (cell) {
                        let text = cell.textContent.toLowerCase();
                        row.style.display = text.includes(input) ? '' : 'none';
                    }
                });
            }
        </script>
        <script type="text/javascript">
            // Ya existían searchFactor() y searchEstrategia(), añadimos:
            function searchUnidad() {
                const q = document.getElementById('unidadSearch').value.toLowerCase().trim();
                // Todas las filas dentro de collapseUnidad
                const rows = document.querySelectorAll('#collapseUnidad tbody tr');

                rows.forEach(row => {
                    const text = row.querySelector('.unidad').textContent.toLowerCase();
                    row.style.display = text.includes(q) ? '' : 'none';
                });
            }
        </script>
    @endpush
@endif
