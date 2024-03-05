<div class="modal fade" id="modal-edit-periodo{{$inv_periodo->id_periodo_envio_inf}}" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('periodos-informes.update', $inv_periodo->id_periodo_envio_inf) }}" enctype="multipart/form-data" id="periodos_update">
            {{ csrf_field() }}
            {{ method_field('PATCH') }}
            <input type="hidden" value="{{$inv_periodo->id_periodo_envio_inf}}" name="id_periodo_envio_inf">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Editar periodo.</h5>
                        <button type="button" class="close col-3" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    @if($errors->has('fecha_inicial')||$errors->has('fecha_final')||$errors->has('observacion_periodo')||$errors->has('diffDias'))
                        <div class="alert alert-danger row">
                            <ul>
                                @foreach ($errors->get('fecha_inicial') as $error)
                                    <li>Ingresa la fecha inicial</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('fecha_final') as $error)
                                    <li>Ingresa la fecha final</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('diffDias') as $error)
                                    <li>El intervalo de las fechas debe ser mínimo de 10 días</li>
                                @endforeach
                            </ul>
                            <ul>
                                @foreach ($errors->get('observacion_periodo') as $error)
                                    <li>Ingresa la observación del periodo de informes</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col">
                            <label>Fecha de inicio:</label>
                            <input class="form-control" type="date" id="fecha_inicial" name="fecha_inicial" value={{$inv_periodo->fecha_inicio}}>
                        </div>
                        <div class="col">
                            <label>Fecha de fin:</label>
                            <input class="form-control" type="date" id="fecha_final" name="fecha_final" value={{$inv_periodo->fecha_fin}}>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label class="mt-2">Observación:</label>{{--old("observacion_metas.".$meta->id_protprod)--}}
                            <textarea class="form-control" name="observacion_periodo" id="observacion_periodo" rows="14" >{{$inv_periodo->observacion}}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-white">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="actualizar_periodo">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{--@push('scripts')
    <script>
        $('#actualizar_periodo').click(function (){

            Swal.fire({
                title: '¿Estás seguro?',
                text: '¿Deseas actualizar el periodo?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, agregar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Si el usuario confirma, envía el formulario
                    document.getElementById('periodos_update').submit();
                }
            });
        })
    </script>
@endpush--}}
