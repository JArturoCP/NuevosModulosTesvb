<div class="modal fade text-start" id="modal-resumen-resultados-{{$protocolo->id_protocolo}}" tabindex="-1" aria-labelledby="modal-productos-esperados-{{$protocolo->id_protocolo}}" aria-hidden="true">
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

                <h4 class="title mt-3 text-primary">Comentarios de {{$protocolo->titulo}}</h4>
                <p class="text-primary">{{date("d-m-Y",strtotime($protocolo->f_inicio))}} al {{date("d-m-Y",strtotime($protocolo->f_fin))}}</p>
                <table class="table table-striped mb-0">
                    <thead>
                        <th>Rubro</th>
                        <th>Valor</th>
                        <th>Comentario</th>
                    </thead>
                    <tbody>
                    @foreach($protocolo->showResultados($protocolo) as $resultado)
                        <tr>
                            <td>{{$resultado->descripcion_a}}</td>
                            <td>{{$resultado->descripcion_v}}</td>
                            <td>{{$resultado->comentario}}</td>

                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <p class="text-primary">
                    {{$protocolo->showResultadoEvaluacion($protocolo)->comentario ?? "Sin comentarios"}}
                </p>


                <div class="mt-4 justify-content-center row">
                    <button type="submit" class="btn btn-success" data-dismiss="modal">Cerrar</button>
                </div>

            </div>
        </div>
    </div>
</div>

