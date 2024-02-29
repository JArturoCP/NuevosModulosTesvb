<div class="modal fade" id="modalperiodo" role="dialog">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('periodos-informes.store') }}" enctype="multipart/form-data" id="periodos_create">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <div class="row col-4">
                        <h5 class="modal-title" id="exampleModalLongTitle">Añadir periodo.</h5>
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
                            <input class="form-control" type="date" id="fecha_inicial" name="fecha_inicial">
                        </div>
                        <div class="col">
                            <label>Fecha de fin:</label>
                            <input class="form-control" type="date" id="fecha_final" name="fecha_final">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label class="mt-2">Observación:</label>
                            <textarea class="form-control" name="observacion_periodo" id="observacion_periodo" rows="14">{{old("observacion_periodo")}}</textarea>
                        </div>
                    </div>
                </div>

                {{--@php
                    $fechaInicial = new \DateTime(old('fecha_inicial'));
                    $fechaFinal = new \DateTime(old('fecha_final'));
                    $diferencia = $fechaInicial->diff($fechaFinal);
                    $diffDias = $diferencia->days;
                @endphp

                @dd($fechaInicial,$fechaFinal,$diferencia,$diffDias)

                <input type="hidden" name="diffDias" value="{{ $diffDias }}">--}}

                <div class="modal-footer border-white">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="guardar_periodo">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        $('#guardar_periodo').click(function (){
            var fecha_inicio = new Date($('#fecha_inicial').val());
            var fecha_fin = new Date($('#fecha_final').val());
            const diffmilisegundos = Math.abs(fecha_inicio - fecha_fin);
            const diferenciadias = Math.ceil(diffmilisegundos / (1000 * 60 * 60 * 24));

            Swal.fire({
                title: '¿Estás seguro?',
                text: '¿Deseas agregar un periodo de '+diferenciadias+' días?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, agregar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Si el usuario confirma, envía el formulario
                    document.getElementById('periodos_create').submit();
                }
            });
        })
    </script>
@endpush

