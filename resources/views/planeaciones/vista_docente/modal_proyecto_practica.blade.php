@if(session('proyectoPractica'))
    @php
        $grupo = session()->get('grupo');
        $unidad = session()->get('unidad');
    @endphp
    <div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <form method="POST" action="{{ route('ProyectoPractica.store')}}" role="form" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                        <input type="hidden" name="id_encabezado" value="{{ $id_encabezado }}">
                        <input type="number" name="id_unidad" value="{{ $unidad->id_unidad }}" hidden>
                        <input type="number" name="grupo" value="{{ $grupo }}" hidden>
                        <table class="table table-bordered table-striped" style="table-layout: fixed;">
                            <thead class="thead-light">
                            <tr>
                                <th colspan="3" class="text-center">PLANEACIÓN DE PROYECTOS Y/O PRÁCTICAS</th>
                            </tr>
                            <tr>
                                <th>Unidad</th>
                                <th>Competencia</th>
                                <th>Descripción</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center align-middle">{{ $unidad->numero }}</td>
                                <td class="text-center align-middle">{{ $unidad->competencia }}</td>
                                <td>
                                    <textarea name="Descripcion_p" class="form-control" rows="4" required></textarea>
                                </td>
                            </tr>
                            </tbody>
                        </table>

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
        </script>
    @endpush
@endif
