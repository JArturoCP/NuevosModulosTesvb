<!DOCTYPE html>
<html>
<head>
	@php
        $num_ses = 0;
        $num_pp = 0;
        $hrs_teo = 0;
        $hrs_practica = 0;
        $fechas_no_laborales = $fechas_no_laborales? $fechas_no_laborales:array();

	@endphp
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<style>
		.color-body{
			background-color: #D9D9D9;
		}
		.page-break {
		    page-break-after: always;
		}
		footer {
			position: fixed;
			bottom: -10px;
			right: 60px;
			/** Extra personal styles **/
			color: black;
		}
		header {
			position: fixed;
			top: -20px;
			left: 60px;
			right: 60px;
			height: 50px;
		}
	</style>
	<style>
		table{
			width: 100%;

		}
		table, th, td {
			padding-left: 5px;
		  	border: 1px solid black;
		  	border-collapse: collapse;
		}
		body{
			padding-left: 5%;
			padding-right: 5%;
			padding-top: 3%;
		}
		th{
			background-color: #A6A6A6;
			padding: 7px;
		}
		.v-line{
			position: fixed;
			right: 235px;
			border-left: thick solid #D9D9D9;
			height:40px;
		}
		img{
			padding-left: 3px;
			padding-right: 7px;
			opacity: 0.5;
		}
	</style>
	<title>Planeacion </title>

</head>
<body>
	<header>

		<img  src="{{asset('/images/gem.png')}}" height="40px">
		<img  src="{{asset('/images/gemr.png')}}" height="40px" align="right">
		<img  src="{{asset('/images/logo_tec.png')}}" height="40px" hspace="5px" align="right">
		<div class="v-line"></div>
	</header>
	<footer>
		<p>FO-TESVB-54 V.1 01/07/2019 </p>
	</footer>
	<main>
        <table class="table table-bordered">
            <tr>
                <th scope="col" colspan="2">Materia</th>
                <td>{{$datos_materia_docente[0]->materia}}</td>
                <th scope="col" colspan="2">Grupo</th>
                <td>{{$datos_materia_docente[0]->grupo}} </td>
            </tr>
            <tbody>
            <tr>
                <th scope="row">Competencia</th>
                <td colspan="5">{{$datos_materia_docente[0]->competencia_d}}</td>
            </tr>
            <tr>
                @if(sizeof($fechas_no_laborales) >0)
                    <th scope="row">Número de Sesiones de la asignatura</th>
                    <td>{{count($fechas_no_laborales)}}</td>
                    <th scope="row">Fecha de Inicio de la primera sesión de clases</th>
                    <td> {{$fechas_no_laborales[0]}} </td>
                    <th scope="row">Fecha de Término de la última sesión de clases</th>
                    <td>{{$fechas_no_laborales[count($fechas_no_laborales) - 1]}}</td>
                @endif
            </tr>
            <tr>
                <th scope="row" colspan="6">Referencias</th>
            </tr>
            <tr>
                <td colspan="6">{{$datos_materia_docente[0]->fuentes_i}}

                </td>
            </tr>
            </tbody>
        </table>

	<table class="page-break">
		<tr>
			<th colspan="6">SECUENCIA DE CONTROL ADMINISTRATIVO </th>
		</tr>
		<tr style="text-align: center;">
			<td class="color-body" rowspan="2">Tema (Unidades)</td>
			<td class="color-body" colspan="3">Fechas(dia/mes/año)</td>
			<td class="color-body" rowspan="2">Sello y/o Firma de Servicios Escolares</td>
			<td class="color-body" rowspan="2">Índice de Reprobación</td>
		</tr>
		<tr style="text-align: center;">
			<td class="color-body" width="16%">Evaluación</td>
			<td class="color-body">Revisión de la evaluación</td>
			<td class="color-body">Entrega Servicios Escolares</td>
		</tr>
		@foreach($fecha_eva as $fechas)
			@foreach($fechas as $f)
				<tr>
					<td height="100px">{{$f->numero}}.- {{$f->nombre}}</td>
					<td>{{$f->fecha_evaluacion}}</td>
					<td>{{$f->fecha_revision}}</td>
					<td>{{$f->fecha_entrega}}</td>
					<td></td>
					<td></td>
				</tr>
			@endforeach
		@endforeach

	</table>

	{{--@foreach($unidades as $key=>$subtema)

		<table class="page-break">
			<tr>
				<th colspan="6">SECUENCIA DIDÁCTICA</th>
			</tr>
			<tr>
				<td class="color-body">Unidad</td>
				<td style="text-align: center; width: 10% ">{{$subtema[0]->numero}}</td>
				<td class="color-body">Tema</td>
				<td colspan="3">{{$subtema[0]->nombre}}</td>
			</tr>
			<tr>
				<td class="color-body">Número de Sesiones</td>
				<td></td>
				<td class="color-body">Sesiones Prácticas  </td>
				<td></td>
				<td class="color-body">Sesiones Teóricas </td>
				<td width="50px"></td>
			</tr>

			@foreach($subtemas_sesion as $sub_ses)
				@if(count($sub_ses) >= 0)
					@if($sub_ses[0]->unidad == $subtema[0]->numero)
						<tr>
							<td style="width: 15%;" class="color-body">Competencia Específica del Tema</td>
							<td colspan="5">{{$sub_ses[0]->competencia}}</td>
						</tr>
					@endif
				@endif
			@endforeach

			<tr>
				<td class="color-body" >No. de Sesión</td>
				<td class="color-body">Fecha</td>
				<td class="color-body" >Subtema y/o práctica</td>
				<td class="color-body">Estrategia(s) de Instrucción</td>
				<td class="color-body" colspan="2">Producto (s) y/o Aprendizaje (s)Esperado(s)</td>
			</tr>
			@foreach($fechas_sesion as $k => $ses)
			    @foreach($ses as $key => $s)
			        @if($subtema[0]->numero == $s->unidad)
						<tr>
							<td>{{$num_ses=$num_ses + 1}}</td>
							<td>{{$s->fecha_sesion}}</td>
							<td style="padding-left: 20px;">
								@foreach($subtemas_sesion[$s->unidad] as $sub)
                                    @if($sub->unidad == $subtema[0]->numero && $sub->fecha_sesion == $s->fecha_sesion)
                                        {{$sub->subtema}}
                                    @endif
                                @endforeach
							</td>
							<td style="padding-left: 20px;">
								@foreach($estrategias_sesion[$s->unidad] as $est)
	                                @if($est->unidad == $subtema[0]->numero && $est->fecha_sesion == $s->fecha_sesion)
	                                    <li>{{$est->estrategias}}</li>
	                                @endif
	                            @endforeach
							</td>
							<td colspan="2" style="padding-left: 20px;">
								@foreach($productos_sesion[$s->unidad] as $prod)
                                    @if($prod->unidad == $subtema[0]->numero && $prod->fecha_sesion == $s->fecha_sesion)
                                        <li>{{$prod->producto}}</li>
                                    @endif
                                @endforeach
							</td>
						</tr>
					@endif
				@endforeach
			@endforeach
		</table>
	@endforeach--}}

	@foreach($contenido as $cont)
	<table class="page-break">
		<tr>
			<th colspan="4">SISTEMA DE EVALUACIÓN Unidad {{$cont[0]->numero}} </th>
		</tr>
		<tr style="text-align: center;">
			<td width="25%" class="color-body">Ejes</td>
			<td width="25%" class="color-body">Competencia</td>
			<td width="25%" class="color-body">Factores y/o Criterios de Evaluación</td>
			<td width="25%" class="color-body">Ponderación</td>
		</tr>
		@foreach($cont as $c)
					@if($c->eje == 1)
					<tr>
						<td>ser</td>
						<td rowspan="4" style="text-align: justify; padding: 5px;">{{$c->competenciaG}}</td>
						<td>{{$c->factor}}</td>
						<td style="text-align: center;">{{$c->ponderacion}}%</td>
						</tr>
					@endif
					@if($c->eje == 2)
					<tr>
						<td>Conocer</td>
						<td>{{$c->factor}}</td>
						<td style="text-align: center;">{{$c->ponderacion}}%</td>
					</tr>
					@endif
					@if($c->eje == 3)
					<tr>
						<td>Hacer</td>
						<td>{{$c->factor}}</td>
						<td style="text-align: center;">{{$c->ponderacion}}%</td>
					</tr>
					@endif
					@if($c->eje == 4)
					<tr>
						<td>Convivir</td>
						<td>{{$c->factor}}</td>
						<td style="text-align: center;">{{$c->ponderacion}}%</td>
					</tr>
					@endif
		@endforeach
		<tr>
			<td class="color-body" colspan="1">Total</td>
			<td colspan="3" style="text-align: right; padding-right: 97px;">100%</td>
		</tr>
		<tr>
			<td class="color-body" colspan="1">Control de Cambios </td>
			<td colspan="3"></td>
		</tr>
	</table>
	@endforeach
	 @if( count($pp) > 0)
        <table class="borde"  class="page-break">
            <tr class="borde">
                <th class="borde" colspan="4" style="text-align: center; background-color: #A6A6A6;">PLANEACIÓN DE PROYECTOS Y/O PRÁCTICAS</th>
            </tr>
            <tr class="borde" style="text-align: center;">
                <td style="background-color: #D9D9D9;" class="borde" width="10%">No. de Proyecto /Práctica</td>
                <td style="background-color: #D9D9D9;" class="borde" width="25%">Unidad</td>
                <td style="background-color: #D9D9D9;" class="borde" width="50%">Competencia</td>
                <td style="background-color: #D9D9D9;" class="borde" width="15%">Ponderación</td>
            </tr>
            @foreach($pp as $pu)
                @foreach($pu as $p)
                    <tr>
                        <td style="text-align: center;" class="borde">{{$num_pp = $num_pp + 1}}</td>
                        <td style=" padding-left: 30px; text-align: justify;" class="borde">{{$p->numero}}.- {{$p->nombre}}</td>
                        <td style="text-align: justify; padding: 10px;" class="borde">{{$p->competenciaU}}</td>
                        <td style="text-align: center;" class="borde">{{$p->ponderacion}}%</td>
                    </tr>
                @endforeach
            @endforeach
        </table>
    @endif
	<table>
			<tr>
				<th colspan="6">FUENTES DE INFORMACIÓN</th>
			</tr>
			<tr>
				<td colspan="6">
					{{$datos_materia_docente[0]->fuentes_i}}
				</td>
			</tr>
		</table>
</main>
</body>

</html>
