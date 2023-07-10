@if(session("proyectoPractica"))
@php
$grupo= session()->get("grupo");
$unidad = session()->get("unidad");
@endphp
<div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <form method="POST" action="{{ route('ProyectoPractica.store')}}" role="form" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                    	<input type="number" name="id_unidad" value="{{$unidad->id_unidad}}" hidden>
                    	<input type="number" name="grupo" value="{{$grupo}}" hidden>
                    	<table class="table" style="table-layout: fixed;">
                    		<tr>
                    			<th colspan="3" style="text-align: center;">PLANEACIÓN DE PROYECTOS Y/O PRÁCTICAS</th>
                    		</tr>
                    		<tr>
                    			<td>Unidad</td>
                    			<td>Competencia</td>
                    			<td>ponderacion</td>
                    		</tr>
                    		<tr>
                                <td rowspan="4" style="text-align: justify; vertical-align: middle;">{{$unidad->numero}}</td>
                    			<td rowspan="4" style="text-align: justify; vertical-align: middle;">{{$unidad->desc_proyecto}}</td>
                    			<td rowspan="4" style="text-align: justify; vertical-align: middle;">{{$unidad->competencia}}</td>
                    			<td style="vertical-align: middle;"><input type="number" name="ponderacion" required></td>
                    		</tr>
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
@endif
