<div class="modal fade text-start" id="modal-tarjeta-tecnica-{{$protocolo->id_protocolo}}" tabindex="-1" aria-labelledby="modal-productos-esperados-{{$protocolo->id_protocolo}}"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">

            <style>
                .titulo-resaltado {
                    background-color: white;
                    font-weight: bold;
                    color: #515051;
                }
            </style>

            <div class="modal-header">
                <div class="row col-8">
                    <h5 class="modal-title" id="exampleModalLongTitle"></h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body p-5">
                    <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                    <p class="text-primary">{{date("d-m-Y",strtotime($protocolo->f_inicio))}} al {{date("d-m-Y",strtotime($protocolo->f_fin))}}</p>
                    <table class="table table-striped mb-0">
                        <tbody>
                            <tr> Investigadores
                                <td>{{$protocolo->investigadorResponsable->user->name}}</td>
                                <td>Responsable</td>
                                <td></td>
                            </tr>
                            @foreach($protocolo->investigadorColaborador as $investigador)
                                <tr>
                                    <td>{{$investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados'}}</td>
                                    <td>{{$investigador->user->tipo_usuario == 2 ?'Colaborador':'Estuadiante Colaborador'}}</td>
                                </tr>
                            @endforeach
                            @foreach($protocolo->investigadorestudiante as $investigador)
                                <tr>
                                    <td>{{$investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados'}}</td>
                                    <td>Estuadiante Colaborador</td>
                                </tr>
                            @endforeach
                            {{--@foreach($protocolo->investigadoresExternos as $investigador)
                                <tr>
                                    <td>{{$investigador->nombre ?? 'Sin datos registrados'}}</td>
                                    <td>Externo</td>
                                </tr>
                            @endforeach--}}
                        </tbody>
                    </table>
                    <table class="table table-striped mb-0">
                        <tbody>
                            <tr>Productividad
                                <td>Numero de Productos Esperados</td>
                                <td>{{count($protocolo->productosEsperados) ?? 'Sin datos registrados'}}</td>
                            </tr>
                        </tbody>
                    </table>
                    <table>
                        <tbody>
                            Productos esperados
                                @foreach($protocolo->productosEsperados as $prode)
                                    <tr>
                                        <td>{{$prode->descripcion_pe}}</td>
                                    </tr>
                                @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4 justify-content-center row">
                        <button type="submit" class="btn btn-success" data-dismiss="modal">Cerrar</button>
                    </div>
            </div>
        </div>
    </div>
</div>
