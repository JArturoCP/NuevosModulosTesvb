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

    //dd($fechas_sesion);
    // Agregar las fechas no laborales
        foreach ($fechas_no_laborales as $key => $value) {
            array_push($fechas_semestre, $value);
        }

        // Agregar las fechas de sesión ya utilizadas
        foreach ($fechas_sesion as $key => $fechas_de_ses) {
            foreach($fechas_de_ses as $value){
                array_push($fechas_no_disp, $value->fecha_sesion);
            }
        }

        // Agregar las fechas de evaluación, revisión y entrega
        foreach($fechas_evaluacion as $fechas){
            foreach($fechas as $f){
                array_push($fechas_no_disp, $f->fecha_evaluacion);
                array_push($fechas_no_disp, $f->fecha_revision);
            }
        }

        $array = array_diff($fechas_semestre, $fechas_no_disp);
        $numero_ses = count($fechas_no_disp) + 1;
    @endphp
    <div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <form method="POST" action="{{ route('planeacion.store')}}" role="form"  enctype="multipart/form-data">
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
                                        <select name="fecha" id="select" data-toggle="tooltip" data-placement="top" title="Seleccione una fecha del calendario">
                                            @foreach($array as $a)
                                                <option value="{{$a}}">{{$a}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                <input type="number" name="numeroSesion" value="{{$numero_ses}}" hidden >
                            </div>
                            <div class="accordion" id="accordionExample1" class="nav-link collapsed">
                                @foreach($temas as $tema)
                                    <input type="hidden" name="id_unidad" value="{{$tema[0]->id_unidad}}">
                                    <input type="hidden" name="id_encabezado" value="{{$planEncabezado[0]->id_encabezado}}">
                                    <input type="hidden" name="id_temario" value="{{$datos_materia_docente[0]->id_temario}}">
                                    <input type="text" name="grupo" value="{{$planEncabezado[0]->grupo}}" hidden>

                                    <div class="accordion-item">
                                        <div class="card-header" id="headingOne1">
                                            <h5>
                                                <button style="width: 100%; text-align: left;" class="btn" type="button" data-toggle="collapse" data-target="#collapseUnidad" aria-expanded="true" aria-controls="collapseOne">
                                                    Temas de la unidad: {{$tema[0]->nombre}}
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapseUnidad" class="accordion-collapse collapse" aria-labelledby="headingOne1" data-parent="#accordionExample1">
                                            <div class="accordion-body">
                                                <div class="card shadow mb-4">
                                                    <table class="table">
                                                        <thead>
                                                        <tr>
                                                            <th width="90%">Tema</th>
                                                            <th>Seleccionar</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($tema['unidades'] as $key => $subte)

                                                            <tr>
                                                                <td width="90%" style="{{ $subte->select ? 'background-color: #eeeeee' : '' }}"> <label for="subtema{{$subte->id_subtema}}" class="overflow-auto">{{$subte->descripcion}}</label></td>

                                                                <td class="form-group" style="text-align: center;">
                                                                    <input type="checkbox" id="subtema{{$subte->id_subtema}}" name="subtemaSelected[]" value="{{$subte->id_subtema}}">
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
                                                                <td width="90%" style="{{$evento->select ? 'background-color: #eeeeee' : ''}}">
                                                                    <label for="evento{{$evento->id_evento}}">{{$evento->descripcion}}</label></td>
                                                                <td class="form-group" style="text-align: center">
                                                                    <input type="checkbox" id="evento{{$evento->id_evento}}" name="eventoSelected[]" value="{{$evento->id_evento}}">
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
                                    <div  id="collapseEstrategias" class="accordion-collapse collapse" aria-labelledby="headingOne2"
                                        data-parent="#accordionExample2">
                                         <div class="accordion-body">
                                             <div class="card shadow mb-4">
                                                 {{--<div style="padding-bottom: 10px; text-align: right;">
                                                     <a type="button" data-toggle="tooltip" title="Agregar estrategia" href="{{route('plan-estrategias.create', [$datos_materia_docente[0]->id_temario,$tema[0]->id_unidad])}}"class="btn btn-info btn-icon-split">
                                                         <span class="icon text-white-50">
                                                             <i class="fas fa-plus-circle"></i>
                                                         </span>
                                                         <span class="text">Agregar  </span>
                                                     </a>
                                                </div>--}}
                                                  <table class="table">
                                                      <thead>
                                                          <tr>
                                                              <th width="90%">Estrategia</th>
                                                              <th style="text-align: center;">Seleccionar</th>
                                                          </tr>
                                                      </thead>
                                                      <tbody>
                                                          @foreach($estrategias as $estrategia)
                                                              <tr>
                                                                  <td width="90%"><label for="estrategia{{$estrategia->id_estrategia}}">{{$estrategia->estrategias}}</label></td>
                                                                  <td class="form-group" style="text-align: center;"  >
                                                                      <input  type="checkbox" id="estrategia{{$estrategia->id_estrategia}}" name="estrategiaSelected[]" value="{{$estrategia->id_estrategia}}" >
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
                                            <button class="btn" type="button" >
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
                                                                  <input id="producto{{ $producto->id_factor }}" type="checkbox" name="productoSelected[]" value="{{ $producto->id_factor }}">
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

                                    <input id="hora_teorica" type="checkbox" name="tipoDeHora[]" value="1"> <label for="hora_teorica"> Teórica</label>
                                    <input id="hora_practica" type="checkbox" name="tipoDeHora[]" value="2"> <label for="hora_practica"> Práctica</label>
                                </div>
                                <div class="form-group">
                            <input type="text" name="id_temario"  value="{{$datos_materia_docente[0]->id_temario}}" hidden>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @push("scripts")

        <script type="text/javascript">
            $(document).ready(function (){
                $("#unidad_subtema").modal()
            })
            $(document).ready(function(){
                // Inicializa los tooltips
                $('[data-toggle="tooltip"]').tooltip();
            });
                function searchFactor() {
                // Obtener el valor de búsqueda
                let input = document.getElementById('factorSearch').value.toLowerCase();

                // Obtener todas las filas de la tabla
                let rows = document.querySelectorAll('#factorTable tr');

                // Recorrer las filas y mostrar/ocultar según la búsqueda
                rows.forEach(row => {
                // Verificar si la fila tiene un factor o un encabezado de eje
                let factor = row.querySelector('.factor');
                if (factor) {
                // Verificar si el texto del factor contiene el valor buscado
                let text = factor.textContent.toLowerCase();
                if (text.includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
            }
            });
            }
        </script>
    @endpush
@endif
@include("planeaciones.plan-subtemas.edit")
@include("planeaciones.plan-estrategia.create")
