@extends('layouts.template')

@section('template_title')
    Evaluación de Protocolos
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="http://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css" rel="stylesheet" >
@endsection

@section('content')


    <div class="container-fluid">
            <div class="card">
            <div class="card-header">
                    <input type="hidden" value="create" name="mode">
                    @csrf
                <div style="display: flex; justify-content: space-between; align-items: center;">
                <span id="card_title">
                    {{ __('Evaluacion de Protocolos') }}
                </span>
                </div>
            </div>
                <div >
                    <div class=" text-dark text-center">

                        <h3>EVALUACIÓN DE PROTOCOLOS DE INVESTIGACIÓN</h3>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="col-10 offset-1">
                    <div class="text-md text-primary mb-1">Título del Proyecto:
                        <span class="text-md mb-0 mr-3 text-secondary">{{$protocolo->titulo}}</span>
                    </div>
                    <div class="text-md text-primary mb-1">Nombre del Investigador:
                        <span class="text-md mb-0 mr-3 text-secondary">{{Auth::user()->name}}</span>
                    </div>
                    <div class="text-md text-primary mb-1">Periodo de Vigencia:
                        <span class="text-md mb-0 mr-3 text-secondary">{{date("d-m-Y",strtotime($protocolo->f_inicio))}} al {{date("d-m-Y",strtotime($protocolo->f_fin))}}</span>
                    </div>
                    <div class="card-footer">
                        <div class="justify-content row">
                            <!--Botones-->
                            <a href="#" data-toggle = "modal" data-target = "#modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}" title="Tarjeta Técnica" class="btn btn-light position-relative mx-1">
                                <i class="fas fa-tasks"></i>
                            </a>
                            @include("investigacion.protocolos.tarjeta-tecnica")
                            <a href="{{ route('investigacion-g-cronograma.cronograma', $protocolo->id_protocolo) }}" class="btn btn-warning position-relative mx-1" target="_blank" title="Cronograma">
                                <i class="far fa-calendar-alt"></i>
                            </a>
                            <!--Componente documento-->

                               {{----}} @include('investigacion.componentes.documentos',
                                     ['modal' => 'documento-protocolo-'.$protocolo->id_protocolo,
                                         'propietario_id' => $protocolo->id_protocolo,
                                         'propietario_type' => 'App\Models\investigacion\InvProtocolo',
                                         'propietario' => $protocolo,
                                         'evaluacion' => true])
                            <!--End componente documento-->

                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('investigacion-r-estructura.evaluacionSave', $protocolo->id_protocolo) }}"  role="form" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                        <div class="col-10 offset-1">
                            <div class="form-group">
                                <h5 ><span class="badge-primary ">Estructura del Protocolo</span></h5>
                                <input class="form-check-input-center" type="hidden" name="campo_oculto" value="{{$protocolo->asignacionEvaluacion["id_asignaeva"]}}">
                                <table id="table-esctructura" class="table table-bordered">
                                    <thead>
                                    <tr class="table-warning"><th>ASPECTOS A EVALUAR</th>
                                        @foreach($valor as $valore)
                                            <th>{{$valore->descripcion_v}}</th>
                                        @endforeach

                                        <th>COMENTARIOS</th>
                                    </tr></thead>
                                    <tbody >
                                    @foreach ($aspectos as $aspecto)
                                        <tr>
                                            <td>{{ $aspecto->descripcion_a }}</td>
                                            @foreach($valor as $valore)
                                                <td> <label class="form-check-label" ><input class="form-check-input-center" type="radio" name="aspecto[{{$aspecto->id_aspecto}}]"  value="{{$valore->id_valor}}" {{old("aspecto.".$aspecto->id_aspecto)==$valore->id_valor ? 'checked' : ''}}></label></td>
                                            @endforeach
                                            @foreach($aspeval as $aspev)
                                            @endforeach

                                            <td> <label class="form-label"><textarea class="form-control" type="text"  name="comentario[{{$aspecto->id_aspecto}}]" >{{old("comentario.".$aspecto->id_aspecto)}}</textarea></label></td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                {{--<h5 ><span class="badge-primary ">Pertinencia y Otros Aspectos Relevantes</span></h5>--}}
                                <h5 ><span class="badge-primary ">RESULTADO DE LA EVALUACIÓN</span></h5>

                                <div class="text-dark m-sm-3">
                                    @foreach ($resultados as $resultado)
                                        @php
                                            $existeTipo2 = $protocolo->asignacionEvaluacion->evaluacion()->where('id_resultado', 2)->exists();
                                        @endphp
                                        @if ($existeTipo2)
                                            @if(!in_array($resultado->id_resultado, [2, 4, 5, 6, 7, 8]))
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="resultado_final" value="{{$resultado->id_resultado}}" {{old('resultado_final')==$resultado->id_resultado?"checked":""}}>
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        {{$resultado->descripcion_r}}
                                                    </label>
                                                </div>
                                            @endif
                                        @else
                                            @if($resultado->id_resultado<=3)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="resultado_final" value="{{$resultado->id_resultado}}" {{old('resultado_final')==$resultado->id_resultado?"checked":""}}>
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        {{$resultado->descripcion_r}}
                                                    </label>
                                                </div>
                                            @endif
                                        @endif
                                    @endforeach
                                        <div class="form-floating">
                                                <textarea class="form-control" type="text" name="comentarios"  style="height: 100px">{{old('comentarios')?old('comentarios'):($protocolo->asignacionEvaluacion->evaluacion?$protocolo->asignacionEvaluacion->evaluacion->comentario:"")}}</textarea>
                                                <label for="floatingTextarea2">Comentarios</label>
                                        </div>
                                </div>
                                <button type="submit" id="table-esctructura" class="btn btn-primary">
                                    <span class="text ">Guardar</span>
                                </button>
                            </div>

                        </div>
                    </div>
                    </div>
                </form>
        </div>
    </div>

@endsection

@section('js')
    <script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
    <script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
    {!! Toastr::message() !!}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>

{{--<script type="text/javascript">
    $(document).ready( function () {
        $('#table-esctructura').DataTable({
            pageLength : 5,
            lengthMenu: [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
            },
        });
    });
</script>--}}
@endsection
