@if(session("edit_fecha_eva"))
@php
    $id_unidad = session()->get("id_unidad");
    $grupo= session()->get("grupo");
    $fechas_dispo = session()->get("fechas_disp");
    $fechas_no =session()->get("fechas_no_disp");
    $fecha_evaluacion_no_disp = session()->get("fecha_evaluacion_no_disp");
    $unidad = session()->get("unidad");
    $controlAdmin = session()->get("controlAdmin");
    $fechas_semestre = array();
    $fechas_no_disp = array();
    $array = array();


    foreach ($fechas_dispo as  $value) {
            array_push($fechas_semestre, $value);
    }
    foreach ($fechas_no as $key => $fechas_de_ses) {
        foreach($fechas_de_ses as $value){
            array_push($fechas_no_disp, $value->fecha_sesion);
        }
    }
    foreach($fecha_evaluacion_no_disp as $fechas){
        foreach($fechas as $f){
            array_push($fechas_no_disp, $f->fecha_evaluacion);
            array_push($fechas_no_disp, $f->fecha_revision);
            array_push($fechas_no_disp, $f->fecha_entrega);
        }
    }
    $fecha_eva = $controlAdmin->fecha_evaluacion;
    $fecha_rev = $controlAdmin->fecha_revision;
    $fecha_ent = $controlAdmin->fecha_entrega;
    $fechas_no_disp = array_diff($fechas_no_disp, array($fecha_eva));
    $fechas_no_disp = array_diff($fechas_no_disp, array($fecha_rev));
    $fechas_no_disp = array_diff($fechas_no_disp, array($fecha_ent));



    $array = array_diff($fechas_semestre, $fechas_no_disp);
    //dd($controlAdmin->fecha_evaluacion);

   // array_push($array, $controlAdmin->fecha_evaluacion);
  //  array_push($array, $controlAdmin->fecha_revision);
   // array_push($array, $controlAdmin->fecha_entrega);

@endphp
<div class="modal fade bd-example-modal-lg" id="unidad_subtema" tabindex="-1" role="dialog"
         aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-xl ">
            <form method="POST" action="{{ route('ControlAdmin.update', $controlAdmin->id_control_admin)}}" role="form" enctype="multipart/form-data">
                @method('PATCH')
                @csrf
                <div class="modal-content">
                    <div class="modal-body">
                    	<input type="number" name="id_unidad" value="{{$id_unidad}}" hidden>
                    	<input type="number" name="grupo" value="{{$grupo}}" hidden>
                    	<table class="table" style="table-layout: fixed;">
                    		<tr>
                    			<th colspan="4" style="text-align: center;">Editar Fecha Evaluacion</th>
                    		</tr>
                    		<tr>
                    			<td>Unidad</td>
                    			<td>fecha de evaluacion</td>
                    			<td>Fecha de Revisión de la evaluación</td>
                    			<td>Fecha de Entrega Servicios Escolares</td>
                    		</tr>
                            <tr>
                                <td>{{$unidad->numero}}.- {{$unidad->nombre}}</td>
                                <td>
                                    <select id="fechaEva" name="fecha_eva" id="select" onchange ="setNextDate()">
                                        <option >Seleccione una fecha</option>
                                        @foreach($array as $a)
                                            <option value="{{$a}}">{{$a}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select id="fechaRev" name="fecha_rev" id="select" style="pointer-events: none">
                                        <option ></option>
                                        @foreach($array as $a)
                                            <option value="{{$a}}">{{$a}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select id="fechaEnt" name="fecha_entrega" id="select" style="pointer-events: none">
                                        <option ></option>
                                        @foreach($array as $a)
                                            <option value="{{$a}}">{{$a}}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>


                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" onclick="fechasIgual();">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endif
<script type="text/javascript">
    function setNextDate() {
        var select1 = document.getElementById("fechaEva");
        var select2 = document.getElementById("fechaRev");
        var select3 = document.getElementById("fechaEnt");

        var index = select1.selectedIndex;
        if (index < select1.options.length - 1) {
            select2.value = select1.options[index + 1].value;
        } else {
            select2.value = "";
        }
        var index = select2.selectedIndex;
        if (index < select2.options.length - 1) {
            select3.value = select2.options[index + 1].value;
        } else {
            select3.value = "";
        }
    }
    function fechasIgual() {
        var f1 = document.getElementById('fechaEva').selectedIndex;
        var f2 = document.getElementById('fechaRev').selectedIndex;
        var f3 = document.getElementById('fechaEnt').selectedIndex;
        if (f1 === f2 || f2 === f3 || f1 === f3) {
            alert('seleccione fechas difentes para cada opcion');
        }
        else{
            if(this.form.checkValidity()){
                document.getElementById('form').submit();
            }
        }
    }
</script>
<style>
    select {
        -webkit-appearance: none; /* para eliminar la flecha en Chrome, Safari y Opera */
        -moz-appearance: none; /* para eliminar la flecha en Firefox */
        appearance: none; /* para eliminar la flecha en IE y Edge */
        padding: 0 20px; /* para dar espacio para mostrar el texto seleccionado */
        border: none; /* para eliminar el borde predeterminado */
        background-color: #f2f2f2; /* para dar un color de fondo al campo */
        cursor: pointer; /* para mostrar el cursor de selección al pasar sobre el campo */
    }
</style>
