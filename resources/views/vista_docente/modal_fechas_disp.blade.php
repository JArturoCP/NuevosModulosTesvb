@if(session("temas_doc"))
    @php $temas=session()->get("subtema")@endphp
    <div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Temario</h5>
                </div>
                <div class="modal-body">
                    <div class="accordion" id="accordionExample">
                        @foreach($temas as $tema )
                            <div class="col" id="headingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-block text-left" type="button" data-toggle="collapse"
                                            data-target="#collapse{{$tema[0]->id_unidad}}"
                                            aria-expanded="true"
                                            aria-controls="collapseOne">
                                        {{$tema[0]->nombre}}
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse{{$tema[0]->id_unidad}}" class="accordion-collapse collapse"
                                 aria-labelledby="headingOne"
                                 data-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div class="card">
                                        <div class="card-body">
                                            <table class="table table-bordered">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Temas</th>
                                                    <th scope="col">Acciones</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($tema['unidades'] as $key => $tema)
                                                    <tr>
                                                        <td>{{$tema->descripcion}}</td>
                                                        <td>
                                                            <div class="form-check mb-2">
                                                                <input class="form-check-input" type="checkbox"
                                                                       id="autoSizingCheck"
                                                                       data-toggle="tooltip"
                                                                       title="Seleccionar Tema ">
                                                                <a type="button"
                                                                   href="{{ route('plan-subtemas.edit',$tema->id_subtema) }}"
                                                                   class="btn"><i class="fas fa-marker"></i>
                                                                </a>
                                                                <form
                                                                    action="{{ route('plan-subtemas.destroy',$tema->id_subtema) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button
                                                                        style="margin-left:40px;margin-top:-70px;"
                                                                        type="submit" class="btn btn-sm"
                                                                        onclick="return confirm('Are you sure?')">
                                                                        <i class="fas fa-trash"></i></button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <div>
                                                    </div>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="alert alert-danger" role="alert">
                        Hacer que funcione el checkbox y excluya los temas ya seleccionados
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif
@include("plan-subtemas.edit")
