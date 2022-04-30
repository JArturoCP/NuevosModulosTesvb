    @if(session("showTemarios"))
    @php $datos_mat=session()->get("datos_materia")@endphp
    @php $subtemas=session()->get("datos_subtemas")@endphp
    <div class="modal fade bd-example-modal-lg" id="modificar_temarios" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Temarios</h5>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        @foreach($datos_mat as $datos_ma)
                            <tr>
                                <th scope="col">Materia</th>
                                <td>{{ $datos_ma->nombre }}</td>
                                <th scope="col">Semestre</th>
                                <td colspan="3"> {{ $datos_ma->descripcion }}</td>
                            </tr>
                            <tbody>
                            <tr>
                                <th scope="row">Competencia</th>
                                <td colspan="5">{{ $datos_ma->competencia_d }}
                                    <button
                                        type="button" class="btn" data-toggle="modal"
                                        data-target="#modificar_competencia">
                                        <i class="far fa-edit" data-toggle="tooltip"
                                           title="Cargar competencia de  {{ $datos_ma->nombre }} "></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Referencias</th>
                                <td colspan="5">
                                    {{ $datos_ma->fuentes_i }}
                                    <button type="button" class="btn" data-toggle="modal"
                                            data-target="#modificar_referencias">
                                        <i class="far fa-edit" data-toggle="tooltip"
                                           title="Cargar Referencias de  {{ $datos_ma->nombre }} "></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"> Temario</th>
                                <td colspan="1">
                                    <div class="alert alert-danger" role="alert">
                                        Mostrar el temario
                                     </div>
                                </td>
                                <td colspan="4" style="text-align: center">
                                    <div class="mb-3">
                                            <button type="button" class="btn btn-info btn-icon-split"
                                                    data-toggle="modal"
                                                    data-target="#crear_unidad">
                                                <div data-toggle="tooltip" title="Agregar Unidad">
                                                            <span class="icon text-white-50">
                                                            <i class="far fa-edit"></i>
                                                        </span>
                                                    <span class="text">Agregar Unidad</span>
                                                </div>
                                            </button>
                                        <button type="button" class="btn btn-info btn-icon-split"
                                                action="{{route('plan-unidades.create')}}" data-toggle="modal"
                                                data-target="#myModal">
                                            <div data-toggle="tooltip" title=" Cargar Temario">
                                                         <span class="icon text-white-50">
                                                             <i class="fas fa-book"></i>
                                                         </span>
                                                <span class="text">Cargar Temario</span>
                                            </div>
                                        </button>
                                        <a type="button" class="btn btn-info btn-icon-split" data-toggle="modal"
                                           data-target="#Addsubtema">
                                            <div data-toggle="tooltip" title="Agregar Subtema">
                                                         <span class="icon text-white-50">
                                                             <i class="far fa-edit"></i>
                                                         </span>
                                                <span class="text">Agregar Subtema</span>
                                            </div>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        @endforeach
                    </table>
                    <div class="accordion" id="accordionExample"  class="nav-link collapsed">
                        @foreach($subtemas as  $subtema)
                            <div class="accordion-item">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn" type="button" data-toggle="collapse"
                                                data-target="#collapse{{$subtema[0]->id_unidad}}" aria-expanded="true"
                                                aria-controls="collapseOne">
                                            Unidad "{{$subtema[0]->nombre}}"
                                        </button>
                                        <a data-toggle="tooltip" title="Modificar Unidad" type="button"
                                           href="{{ route('plan-unidades.edit',$subtema[0]->id_unidad) }}"
                                           class="btn" style="float: right">
                                            <i class="far fa-edit"></i>
                                        </a>
                                    </h5>
                                </div>
                                <div id="collapse{{$subtema[0]->id_unidad}}" class="accordion-collapse collapse"
                                     aria-labelledby="headingOne"
                                     data-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <div class="card shadow mb-4">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Temas</th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($subtema['unidades'] as $key => $tema)
                                                    <tr>
                                                        <td>{{$tema->id_subtema}}</td>
                                                        <td>{{$tema->descripcion}}</td>
                                                        <td>
                                                            <a type="button" data-toggle="tooltip"
                                                               title="Editar Subtema"
                                                               href="{{ route('plan-subtemas.edit',$tema->id_subtema) }}"
                                                               class="btn">
                                                                <i class="far fa-edit"></i>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <form
                                                                action="{{ route('plan-subtemas.destroy',$tema->id_subtema) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" data-toggle="tooltip"
                                                                        title="Eliminar Subtema"
                                                                        class="btn"
                                                                        onclick="return confirm('desea elimniarlo?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@endif
@include('editar_datos.modificar_referencias')
@include('editar_datos.modificar_competencia')
@include("crear_datos.carga_pdf")
@include("crear_datos.crear_unidad")
@include("plan-subtemas.edit")
@include("plan-subtemas.create")
@include("plan-unidades.edit")


