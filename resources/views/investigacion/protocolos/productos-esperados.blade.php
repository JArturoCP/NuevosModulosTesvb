<div class="modal fade text-start" id="modal-productos-esperados-{{$protocolo->id_protocolo}}" tabindex="-1" aria-labelledby="modal-productos-esperados-{{$protocolo->id_protocolo}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-8">
                    <h5 class="modal-title" id="exampleModalLongTitle">Productos Esperados </h5>
                    <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
            <div class="modal-body px-2 mb-3">
                @if($statusEdit)

                <div class="col-sm-12 col-md-12 text-right mb-2 ">
                        <button type="button"  data-toggle="modal" data-target="#modal-productos-esperados-create-{{$protocolo->id_protocolo}}" class="btn btn-primary btn-rounded btn-icon">
                            <i class="fas fa-plus-circle"></i> Agregar
                        </button>
                    </div>
                    @include("investigacion.protocolos.productos-esperados-create")
                @endif
                <div class="row m-3">
                    @forelse($protocolo->productosEsperados as $producto)
                    <div class="col-xl-6 col-md-6 mb-4">
                        <div class="card border-primary text-white {{$producto->estado==0?'alert-danger':'bg-success'}}">

                            <div class="card-body">
                                <div class="row justify-content-end ">

                                    {{--@dd($protocolo);
                                    @dd($producto->pivot->fecha);

                                    @if($statusEdit && $producto->pivot->fecha > $protocolo->f_fin)
                                        <form action="{{route('investigacion-g-protprod.destroy', $producto->pivot->id_protprod)}}" method="POST" class="eliminar-investigador">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" value="" name="id_investigador">
                                            <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    @endif--}}

{{--REvisar codigo de abajo hecho por chuy--}}
                                    @if($statusEdit && $producto->pivot->fecha > $protocolo->f_inicio && $producto->pivot->fecha < $protocolo->f_fin)
                                        @if($protocolo->estado==1 || $protocolo->estado==8)
                                            <form action="{{route('investigacion-g-protprod.destroy', $producto->pivot->id_protprod)}}" method="POST" class="eliminar-investigador">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" value="" name="id_investigador">
                                                <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                        @endif
                                    @elseif($statusEdit && $producto->pivot->fecha > $protocolo->f_fin && $protocolo->estado == 14)
                                        <form action="{{route('investigacion-g-protprod.destroy', $producto->pivot->id_protprod)}}" method="POST" class="eliminar-investigador">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" value="" name="id_investigador">
                                            <button type="submit" class="btn btn-danger btn-sm mx-1" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    @endif


                                </div>
                                <div class="h5 mb-0 mr-3 font-weight-bold text-800">{{$producto->descripcion_pe}}</div>
                                <p class="mb-">Fecha de Entrega: {{date("d-m-Y",strtotime($producto->pivot->fecha))}}</p>
                                <p class="mb-">Monto Solicitado: {{$producto->pivot->monto_solicitado ?? 0}}</p>

                                {{--<p class="mb-0">Evidencias Validas:</p>--}}
                                <ul>
                                @foreach($producto->evidencias as $evidencia)
                                    <li>{{$evidencia->descripcion_ev}}</li>
                                @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>

                    @empty
                        <p class="text-center">Sin Registros Por Mostrar<p>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</div>


@push("scripts")
    @if(Session::has("open_modal_protprod"))
        @if(Session::get("open_modal_protprod")==$protocolo->id_protocolo)
            <script type="text/javascript">
               $('#modal-productos-esperados-{{$protocolo->id_protocolo}}').modal();
            </script>
        @endif
    @endif
@endpush
