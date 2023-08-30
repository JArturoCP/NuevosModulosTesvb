<div class="modal fade text-start" id="modal-tarjeta-tecnica-{{$investigador->id_investigador}}" tabindex="-1" aria-labelledby="modal-tarjeta-tecnica-{{$investigador->id_investigador}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-8">
                    <h5 class="modal-title" id="exampleModalLongTitle"></h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body p-5">

                @foreach($investigador->protocolos as $protocolo)
                    <h4 class="title mt-3 text-primary">{{$protocolo->titulo}}</h4>
                    <p class="text-primary">Periodo de vigencia: {{date("d-m-Y",strtotime($protocolo->f_inicio))}} al {{date("d-m-Y",strtotime($protocolo->f_fin))}}</p>
                @endforeach

                {{--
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
                    @foreach($protocolo->investigadoresExternos as $investigador)
                        <tr>
                            <td>{{$investigador->nombre ?? 'Sin datos registrados'}}</td>
                            <td>Externo</td>
                        </tr>
                    @endforeach
                    @foreach($protocolo->productosEsperados as $prode)
                        <tr>
                            <td>{{$prode->descripcion_pe}}</td>
                        </tr>
                    @endforeach

                        </tbody>
                    </table> --}}
            </div>
        </div>
    </div>
</div>
