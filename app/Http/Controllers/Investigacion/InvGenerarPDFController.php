<?php

namespace App\Http\Controllers\Investigacion;

//use App\Http\Controllers\PDF\PDF;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PDF\PDF;
use App\Http\Controllers\PDF\PDF116Controller;
use App\Http\Controllers\PDF\PDF118Controller;
use App\Models\GnralPersonal;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvAspeval;
use App\Models\investigacion\InvEvaluacion;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvProtprod;
use App\Models\User;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvAsignaInforme;
use App\Models\investigacion\InvAsignaEvaInf;
use App\Models\investigacion\InvPregInforme;
use App\Models\investigacion\InvPeriodoEnvioInf;
use FontLib\Table\Type\name;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\In;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use function Symfony\Component\String\u;

class InvGenerarPDFController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function pdfinforme($id)
    {
        $datos_informe = InvInforme::join("inv_tipo_informes", "inv_informes.id_tipo_informe", "=", "inv_tipo_informes.id_tipo_informe")
            ->where("id_informe", $id)
            ->select("inv_informes.*", "inv_tipo_informes.descripcion")
            ->get();

        $actividades = InvInforme::join("inv_seguimiento_act", "inv_informes.id_informe", "=", "inv_seguimiento_act.id_informe")
            ->join("inv_actividades", "inv_seguimiento_act.id_actividad", "=", "inv_actividades.id_actividad")
            ->where("inv_informes.id_informe", $id)
            ->select("inv_informes.id_informe", "inv_seguimiento_act.id_seguimiento_act", "inv_actividades.id_actividad"
                , "inv_actividades.descripcion", "inv_actividades.etiqueta", "inv_seguimiento_act.cantidad_lograda")
            ->get();

        $metas = InvInforme::join("inv_seguimiento_metas", "inv_informes.id_informe", "=", "inv_seguimiento_metas.id_informe")
            ->join("inv_protprod", "inv_seguimiento_metas.id_protprod", "=", "inv_protprod.id_protprod")
            ->join("inv_productose", "inv_protprod.id_productoe", "=", "inv_productose.id_productose")
            ->where("inv_informes.id_informe", $id)
            ->select("inv_informes.id_informe", "inv_seguimiento_metas.id_seguimiento_metas", "inv_protprod.id_protprod", "inv_productose.id_productose"
                , "inv_productose.descripcion_pe", "inv_seguimiento_metas.cantidad_lograda", "inv_seguimiento_metas.documento")
            ->get();
        //dd($metas->all());

        $protocolos = InvInforme::join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
            ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
            ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
            ->join("inv_lineas", "inv_protocolos.id_linea", "=", "inv_lineas.id_linea")
            ->where("inv_informes.id_informe", $id)
            ->select("inv_informes.id_informe", "inv_protocolos.id_protocolo", "inv_investigadores.id_investigador", "users.id"
                , "users.name", "users.email", "inv_protocolos.clave_registro", "inv_protocolos.resumen", "inv_protocolos.f_inicio", "inv_protocolos.f_fin"
                , "inv_protocolos.titulo", "inv_lineas.clave_linea")
            ->get();

        //Es para obtener los nombres de los estudiantes y colaboradores
        $protocolosInfo = InvProtocolo::join("inv_informes", "inv_protocolos.id_protocolo","=","inv_informes.id_protocolo")
            ->where("inv_informes.id_informe",$id)
            ->select("inv_protocolos.*")
            ->get();

        //Departamento de Investigación en Ciencia y Tecnología:
        $depto = GnralPersonal::join('gnral_unidad_personal','gnral_personales.id_personal','=','gnral_unidad_personal.id_personal')
            ->join('gnral_unidad_administrativa','gnral_unidad_personal.id_unidad_admin','=','gnral_unidad_administrativa.id_unidad_admin')
            ->select('gnral_personales.nombre')
            ->where('gnral_unidad_administrativa.nom_departamento','DEPARTAMENTO DE INVESTIGACIÓN EN CIENCIA Y TECNOLOGÍA')
            ->first();
        //dd($depto);
        //Dirección Académica:
        $direccion = GnralPersonal::join('gnral_unidad_personal','gnral_personales.id_personal','=','gnral_unidad_personal.id_personal')
            ->join('gnral_unidad_administrativa','gnral_unidad_personal.id_unidad_admin','=','gnral_unidad_administrativa.id_unidad_admin')
            ->select('gnral_personales.nombre')
            ->where('gnral_unidad_administrativa.nom_departamento','DIRECCIÓN ACADÉMICA')
            ->first();
        //dd($direccion);

        //Titulo
        $pdf = new PDF116Controller('P', 'mm', 'A4');
        //$pdf = new PDF116('P','mm','A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 7.5);

        //El ancho mide 190
        //El alto mide 270 maso
        //Establecer Y en cualquier valor: $pdf->SetY(270);

        $pdf->Ln(5);
        //Fecha de elaboración
        foreach ($datos_informe as $dato_informe) {
            $pdf->Cell(63.3, 5, utf8_decode(''), 0, 0, 'R');
            $pdf->Cell(63.3, 5, utf8_decode('Fecha de elaboración:'), 0, 0, 'C');
            $pdf->Cell(10.4, 5, utf8_decode(''), 0, 0, 'R');
            $pdf->Cell(10.4, 5, utf8_decode(\Carbon\Carbon::parse($dato_informe->fecha_elaboracion)->format('d')), 1, 0, 'R');
            $pdf->Cell(10.4, 5, utf8_decode(''), 0, 0, 'R');
            $pdf->Cell(10.4, 5, utf8_decode(\Carbon\Carbon::parse($dato_informe->fecha_elaboracion)->format('m')), 1, 0, 'R');
            $pdf->Cell(10.4, 5, utf8_decode(''), 0, 0, 'R');
            $pdf->Cell(10.4, 5, utf8_decode(\Carbon\Carbon::parse($dato_informe->fecha_elaboracion)->format('Y')), 1, 1, 'R');

            $pdf->Cell(126.6, 5, utf8_decode(''), 0, 0, 'R');
            $pdf->Cell(21.1, 5, utf8_decode('DÍA'), 0, 0, 'R');
            $pdf->Cell(21.1, 5, utf8_decode('MES'), 0, 0, 'R');
            $pdf->Cell(21.1, 5, utf8_decode('AÑO'), 0, 1, 'R');
        }

        //Institución
        $pdf->Ln(8);
        $pdf->Cell(0, 8, utf8_decode('Institución: Tecnológico de Estudios Superiores de Valle de Bravo'), 1, 1, 'L');
        $pdf->Ln(8);
        $pdf->SetFillColor(163, 163, 163);

        //Protocolo datos
        foreach ($protocolos as $protocolo) {
            $pdf->Cell(95, 6, utf8_decode('Responsable del proyecto: '), 'TL', 0, 'L');
            $pdf->Cell(95, 6, utf8_decode('Titulo: '), 'TRL', 1, 'L');
            $protocolo->name = ($protocolo->name) ?? 'SIN DATOS REGISTRADOS';

            $pdf->Cell(95, 6, utf8_decode($protocolo->name), 'L', 0, 'L');
            $gety = $pdf->getY();

            //$pdf->MultiCell(95, 6, iconv('UTF-8','ISO-8859-1',$protocolo->titulo), 'LR', 'L');
            $pdf->MultiCell(95, 6, utf8_decode($protocolo->titulo), 'LR', 'L');

            $var = strlen($protocolo->titulo);
            //dd($var);
            $set2 = $pdf->getY() - $gety;
            if ($pdf->getY() > $set2) {
                $pdf->setXY(10, $gety);
                $pdf->Cell(95, 12, utf8_decode(''), 'L', 0, 'L');
                $pdf->Cell(95, 12, utf8_decode(''), 'LR', 1, 'L');
                if($var > 131){
                    $pdf->Cell(95, 12, utf8_decode(''), 'L', 0, 'L');
                    $pdf->Cell(95, 12, utf8_decode(''), 'LR', 1, 'L');
                }
            }

            $pdf->Cell(95, 6, utf8_decode('Correo electrónico: ' . $protocolo->email), 'BL', 0, 'L');
            $pdf->Cell(95, 6, utf8_decode('Linea de investigación: ' . $protocolo->clave_linea), 'BRL', 1, 'L');

            $pdf->Cell(95, 8, utf8_decode('Clave de registro: '), 'L', 0, 'L');
            $pdf->Cell(95, 8, utf8_decode('Vigencia: '), 'LR', 1, 'L');
            $pdf->Cell(95, 8, utf8_decode($protocolo->clave_registro), 'BL', 0, 'C');
            $pdf->Cell(95, 8, utf8_decode('De ' . \Carbon\Carbon::parse($protocolo->f_inicio)->format('d-m-Y') . ' Hasta ' . \Carbon\Carbon::parse($protocolo->f_fin)->format('d-m-Y')), 'BRL', 1, 'C');
        }
        foreach ($datos_informe as $dato_informe) {
            $pdf->Cell(95, 8, utf8_decode('Tipo de informe: '), 'L', 0, 'L');
            $pdf->Cell(95, 8, utf8_decode('Periodo de informe: '), 'LR', 1, 'L');
            $pdf->Cell(95, 8, utf8_decode($dato_informe->descripcion), 'BL', 0, 'C');
            $pdf->Cell(95, 8, utf8_decode('De ' . \Carbon\Carbon::parse($dato_informe->periodo_inicio)->format('d-m-Y') . ' Hasta ' . \Carbon\Carbon::parse($dato_informe->periodo_fin)->format('d-m-Y')), 'BRL', 1, 'C');
        }

        //Metas datos
        $pdf->Ln(8);
        $pdf->Cell(93, 8, utf8_decode('Metas:'), 1, 0, 'C', true);
        $this->funcionencabezado($pdf);
        //dd($metas);
        if ($metas->isEmpty()) {
            $pdf->Cell(190, 8, utf8_decode('Sin metas registradas en este periodo'), 1, 1, 'C');
        }
        else{
            foreach ($metas as $meta) {
                $setY = $pdf->getY();
                $pdf->MultiCell(93, 7, utf8_decode($meta->descripcion_pe), 1, 0,);
                $set2 = $pdf->getY() - $setY;
                $pdf->setXY(103, $setY);
                $pdf->Cell(29, $set2, utf8_decode('1'), 1, 0, 'C');
                $pdf->Cell(28, $set2, utf8_decode($meta->cantidad_lograda), 1, 0, 'C');
                $pdf->Cell(40, $set2, utf8_decode('PDF cargado en el sistema'), 1, 1, 'C');
            }
        }

        //Actividades datos
        $pdf->Ln(8);
        $pdf->Cell(93, 8, utf8_decode('Actividades programadas:'), 1, 0, 'C', true);
        $this->funcionencabezado($pdf);

        //Ver cual de las dos cadenas llega primero a su limite para agregarle espacios en blanco a la que no y asi aumente su tamaño

        foreach ($actividades as $actividad) {

            $actividad->descripcion = str_replace(array("\r", "\n"), '', $actividad->descripcion); // Quitar saltos de linea que contiene la cadena
            $longDesc = $pdf->SaltoLinea(93, $actividad->descripcion);     //66,70,65,75
            $longEtiq = $pdf->SaltoLinea(40, $actividad->etiqueta);        //23,20,27,26,30

            $bandera2 = $longDesc > $longEtiq;
            $saltos2 = $bandera2 ? $longDesc - $longEtiq : $longEtiq - $longDesc;

            $setY = $pdf->getY();

            $pdf->MultiCell(93, 6, utf8_decode($actividad->descripcion) . (!$bandera2 ? str_repeat("\n", $saltos2) : "") . " ", 1, 'L');
            $setY = $pdf->getY() - $setY;   //Obtengo la posisicion de Y y le resto el alto de la multicell para que la siguiente cell se posicione en la altura donde inicia el multicell
            $setY2 = $pdf->getY();    //Obtengo la posicion de Y actual(Justo cuando termina el primer multicell)
            //dd($setY2);
            $pdf->setXY(103, $pdf->getY() - $setY);
            //Pensé en colocar el valor de setY2 ya que contiene el alto de la multicell pero se va bien lejos xd, no entiendo porque sety no
            $pdf->Cell(29, $setY, utf8_decode('1'), 1, 0, 'C');
            $pdf->Cell(28, $setY, utf8_decode($actividad->cantidad_lograda), 1, 0, 'C');

            //En este multicell no puedo colocar $sety debido a que toma el valor como una sola celda pero en realidad hace dos celdas
            $pdf->MultiCell(40, 6, utf8_decode($actividad->etiqueta) . ($bandera2 ? str_repeat("\n", $saltos2) : "") . " ", 1, 1);
            $setY = $pdf->getY();     //Obtengo la posicion de Y actual(Justo cuando termina el segundo multicell)

            $pdf->setXY(10, $setY2 > $setY ? $setY2 : $setY);        //Establezco la posicion de Y tomando el valor maximmo de los dos multicell
        }

        //Observación informe
        $pdf->Ln(8);
        $setY = $pdf->getY();
        $pdf->Cell(0, 8, utf8_decode('Observaciones:'), 1, 1, 'C', true);
        foreach ($datos_informe as $dato_informe) {
            $pdf->MultiCell(0, 7, utf8_decode($dato_informe->observaciones), 1, 'C');
        }
        /*$setY2=$pdf->getY();
        dd($setY2);
        /*if(($setY2-$setY)>(276-$setY))
            $pdf->Cell(0, 8, utf8_decode('Observaciones:'), 1, 1, 'C',true);*/
        if ($pdf->getY() >= 200)
            $pdf->AddPage();

        //Impacto del proyecto                  dd($protocolos);
        $pdf->Ln(8);
        $pdf->Cell(0, 8, utf8_decode('Impacto del proyecto:'), 1, 1, 'C', true);
        foreach ($protocolos as $protocolo) {
            $pdf->MultiCell(0, 7, utf8_decode($protocolo->resumen), 1, 'J');
        }

        //dd($pdf->getY());
        if ($pdf->getY() >= 200)
            $pdf->AddPage();
        //Firmas
        $setY = $pdf->getY();
        $pdf->Cell(63.3, 8, utf8_decode('Responsable del proyecto:'), 'TL', 0, 'C');
        $pdf->MultiCell(63.3, 5, utf8_decode('Investigador(es) colaborador(es):') , 'TLR', 'C');
        $setY = $pdf->getY() - $setY;
        $pdf->setXY(136.6, $pdf->getY() - $setY);
        $pdf->Cell(63.3, 8, utf8_decode('Estudiantes:'), 'TR', 1, 'C');

        $pdf->Cell(63.3, 25, utf8_decode(''), 'L', 0, 'C');
        $pdf->Cell(63.3, 25, utf8_decode(''), 'LR', 0, 'C');
        $pdf->Cell(63.3, 25, utf8_decode(''), 'R', 1, 'C');

        foreach ($protocolos as $protocolo) {
            $protocolo->name = strtoupper($protocolo->name) ?? 'SIN DATOS REGISTRADOS';
            $pdf->Cell(63.3, 5, utf8_decode($protocolo->name), 'L', 0, 'C');
        }
       // dd($depto);
        $Y = $pdf->getY();

        foreach ($protocolosInfo as $protocoloInfo){
            foreach($protocoloInfo->investigadorColaborador as $investigador){
                $inves = $investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados';
                $pdf->setX(73.3);

                $pdf->Cell(63.3, 5, utf8_decode($inves), 'LR', 0, 'C');
                $pdf->Cell(63.3, 5, utf8_decode(''), 'R', 1, 'C');
            }
        }

        //$pdf->setY($Y);
        foreach ($protocolosInfo as $protocoloInfo){
            foreach($protocoloInfo->investigadorestudiante as $investigador){
                $inves_estu = $investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados';
                $pdf->setX(73.3);

                $pdf->Cell(63.3, 5, utf8_decode(''), 'LR', 0, 'C');
                $pdf->Cell(63.3, 5, utf8_decode($inves_estu), 'R', 1, 'C');
            }
        }

        $pdf->Cell(63.3, 3, utf8_decode('___________________'), 'L', 0, 'C');
        $pdf->Cell(63.3, 3, utf8_decode('___________________'), 'LR', 0, 'C');
        $pdf->Cell(63.3, 3, utf8_decode('___________________'), 'R', 1, 'C');

        $pdf->Cell(63.3, 8, utf8_decode('Nombre y firma'), 'LBR', 0, 'C');
        $pdf->Cell(63.3, 8, utf8_decode('Nombre y firma'), 'B', 0, 'C');
        $pdf->Cell(63.3, 8, utf8_decode('Nombre y firma'), 'BRL', 1, 'C');


/*
        //Colaboradores estudiantes y Colaboradores
        $pdf->Ln(8);
        $pdf->Cell(95, 8, utf8_decode('Investigador(es) colaborador(es):'), 'TLR', 0, 'C');
        $pdf->Cell(95, 8, utf8_decode('Estudiantes:'), 'TR', 1, 'C');

        $pdf->Cell(95, 40, utf8_decode(''), 'LR', 0, 'C');
        $pdf->Cell(95, 40, utf8_decode(''), 'R', 1, 'C');
        $Y = $pdf->getY();

        foreach ($protocolosInfo as $protocoloInfo){
            foreach($protocoloInfo->investigadorColaborador as $investigador){
                $inves = $investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados';
                $pdf->Cell(95, 5, utf8_decode($inves), 'LR', 0, 'C');
                $pdf->Cell(95, 5, utf8_decode(''), 'R', 1, 'C');
            }
        }
        $pdf->setY($Y);
        foreach ($protocolosInfo as $protocoloInfo){
            foreach($protocoloInfo->investigadorestudiante as $investigador){
                $inves_estu = $investigador->user->informacionPersonal->nombreCompleto ?? $investigador->user->informacionPersonal->nombre ?? 'Sin datos registrados';
                $pdf->Cell(95, 5, utf8_decode(''), 'LR', 0, 'C');
                $pdf->Cell(95, 5, utf8_decode($inves_estu), 'R', 1, 'C');
            }
        }

        $pdf->Cell(95, 3, utf8_decode('___________________'), 'L', 0, 'C');
        $pdf->Cell(95, 3, utf8_decode('___________________'), 'RL', 1, 'C');

        $pdf->Cell(95, 5, utf8_decode('Nombre y firma'), 'LBR', 0, 'C');
        $pdf->Cell(95, 5, utf8_decode('Nombre y firma'), 'BRL', 1, 'C');
*/
        $pdf->Output();
        exit;
        //B:Inferior  T:Superior  L:Derecha  R:Derecha
    }
    public function pdfevaluacion($id)
    {
        // Titulo
        $tituloProtocolo = InvAsignaInforme::join('inv_informes', 'inv_asigna_informes.id_informe', '=', 'inv_informes.id_informe')
            ->join('inv_protocolos', 'inv_informes.id_protocolo', '=', 'inv_protocolos.id_protocolo')
            ->where('inv_asigna_informes.id_asigna_informes', $id)
            ->select('inv_protocolos.titulo')
            ->get();

        // Investigador
        $nombreInvestigador = InvAsignaInforme::join('inv_informes', 'inv_asigna_informes.id_informe', '=', 'inv_informes.id_informe')
            ->join('inv_protocolos', 'inv_informes.id_protocolo', '=', 'inv_protocolos.id_protocolo')
            ->join('inv_investigadores', 'inv_protocolos.id_investigador', '=', 'inv_investigadores.id_investigador')
            ->join('users', 'inv_investigadores.id_usuario', '=', 'users.id')
            ->where('inv_asigna_informes.id_asigna_informes', $id)
            ->select('users.name')
            ->get();

        //dd($nombreInvestigador);

        //preguntas
        $preguntasInforme = InvAsignaInforme::join('inv_asigna_eva_inf', 'inv_asigna_informes.id_asigna_informes', '=', 'inv_asigna_eva_inf.id_asigna_informes')
            ->join('inv_resultados', 'inv_asigna_eva_inf.id_resultado', '=', 'inv_resultados.id_resultado')
            ->join('inv_preg_informes', 'inv_asigna_eva_inf.id_pregunta', '=', 'inv_preg_informes.id_pregunta')
            ->where('inv_asigna_informes.id_asigna_informes', $id)
            ->select('inv_preg_informes.descripcion', 'inv_resultados.descripcion_r', 'inv_asigna_eva_inf.valor')
            ->get();

        //cumplimiento
        $resultadosCumplimiento = InvAsignaInforme::join('inv_resultados', 'inv_asigna_informes.id_resultado', '=', 'inv_resultados.id_resultado')
            ->where('inv_asigna_informes.id_asigna_informes', $id)
            ->select('inv_resultados.descripcion_r', 'inv_asigna_informes.comentario')
            ->get();

        $datos_informe = InvInforme::join("inv_tipo_informes", "inv_informes.id_tipo_informe", "=", "inv_tipo_informes.id_tipo_informe")
            ->join("inv_asigna_informes", "inv_informes.id_informe",  "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_asigna_informes", $id)
            ->select("inv_informes.*", "inv_tipo_informes.descripcion")
            ->get();

        $fechaEvaluacion = InvAsignaInforme::where('id_asigna_informes', $id)->value('created_at');
        $fechaEvaluacion = date('Y-m-d', strtotime($fechaEvaluacion));

        //  Obtener el periodo de envío
        $fechaActual = now()->toDateString();
        $periodo = InvPeriodoEnvioInf::join('inv_informes', 'inv_informes.id_periodo_envio_inf', '=', 'inv_periodo_envio_inf.id_periodo_envio_inf')
            ->join('inv_asigna_informes', 'inv_informes.id_informe', '=', 'inv_asigna_informes.id_informe')
            ->where('inv_asigna_informes.id_asigna_informes',$id)
            ->select('inv_periodo_envio_inf.fecha_inicio','inv_periodo_envio_inf.fecha_fin')
            ->first();


        //dd($periodo);
        // Formatear el periodo de envío
        $fechaInicio = Carbon::parse($periodo->fecha_inicio)->isoFormat('MMMM');
        $fechaFin = Carbon::parse($periodo->fecha_fin)->isoFormat('MMMM YYYY');
        $periodoEvaluacion = $fechaInicio . '-' . $fechaFin;


        $resultadoCumple = InvAsignaInforme::where('id_asigna_informes', $id)
            ->leftJoin('inv_resultados', 'inv_asigna_informes.id_resultado', '=', 'inv_resultados.id_resultado')
            ->selectRaw('CASE
                                WHEN inv_asigna_informes.id_resultado = 12 THEN "a) Cumplió"
                                WHEN inv_asigna_informes.id_resultado = 13 THEN "b) No cumplió"
                                ELSE "Otro resultado"
                              END AS resultado')
            ->value('resultado');

        $miembroComite = DB::table('inv_asigna_informes')
            ->join('inv_comite', 'inv_asigna_informes.id_comite', '=', 'inv_comite.id_comite')
            ->join('inv_investigadores', 'inv_comite.id_investigador', '=', 'inv_investigadores.id_investigador')
            ->join('users', 'inv_investigadores.id_usuario', '=', 'users.id')
            ->where('inv_asigna_informes.id_asigna_informes', $id)
            ->select('users.name')
            ->first();

        //dd($resultadoCumple);

        //dd($preguntasInforme);


        // Generar el PDF
        $pdf = new PDF118Controller('P','mm','A4');
        //$pdf->SetMargins(20,15,20);
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 7.5);

        $pdf->Ln(5);

        $pdf->Cell(0, 5, utf8_decode('SEGUIMIENTO Y EVALUACIÓN DE PROYECTOS DE INVESTIGACIÓN DEL'), 0, 1, 'C');
        $pdf->Cell(0, 5, utf8_decode('TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'), 0, 1, 'C');
        $pdf->Ln(8);

        //$pdf->SetFontSize(8);
        $pdf->Cell(40, 5, utf8_decode('Título del proyecto:'), 0, 0, 'L');
        foreach ($tituloProtocolo as $titulo) {
            $pdf->MultiCell(140, 5, utf8_decode($titulo->titulo), 0, 'L');
        }

        $pdf->Ln(2);

        $pdf->Cell(40, 5, utf8_decode('Nombre del investigador:'), 0, 0, 'L');
        foreach ($nombreInvestigador as $investigador)
        {
            $pdf->Cell(50, 5, utf8_decode($investigador->name), 0, 1, 'L');
        }

        $pdf->Ln(2);
        $pdf->Cell(40, 5, 'Periodo a evaluar:', 0, 0, 'L');
        foreach ($datos_informe as $dato_informe)
        {
            $pdf->Cell(50, 5, utf8_decode('De ' . \Carbon\Carbon::parse($dato_informe->periodo_inicio)->format('d-m-Y') . ' Hasta ' . \Carbon\Carbon::parse($dato_informe->periodo_fin)->format('d-m-Y')), 0, 1, 'L');
        }

        $pdf->Ln(2);
        $pdf->Cell(40, 5, utf8_decode('Fecha de evaluación:'), 0, 0, 'L');
        $pdf->Cell(63, 5, utf8_decode($fechaEvaluacion), 0, 1,'L');

        $pdf->Ln(8);
        $pdf->Cell(50, 5, 'INFORME TRIMESTRAL', 0, 1, 'L');

        $pdf->Ln(8);
        $pdf->SetFillColor(163, 163, 163);
        $pdf->Cell(75, 10, utf8_decode('Criterios de evalución'), 1, 0, 'C', true);

        $pdf->Cell(29, 10, utf8_decode('Si/No'), 1, 0, 'C', true);

        $pdf->Cell(80, 10, utf8_decode('Comentarios'), 1, 1, 'C', true);

        $valorY= $pdf->GetY();
        $valorY2= $pdf->GetY();
        //dd($valorY);
        foreach ($preguntasInforme as $preguntas)
        {
            $preguntas->descripcion = str_replace(array("\r", "\n"), '', $preguntas->descripcion); // Quitar saltos de linea que contiene la cadena
            $logDescripcion = $pdf->NbLines(75,$preguntas->descripcion);//Pregunta del informe

            $logValor = $pdf->NbLines(80,$preguntas->valor);//Comentarios del informe


            $bandera=$logDescripcion>$logValor;
            $saltos=$bandera?$logDescripcion-$logValor:$logValor-$logDescripcion;

            $setY=$pdf->getY();

            $pdf->MultiCell(75, 10, utf8_decode($preguntas->descripcion).(!$bandera?str_repeat("\n",$saltos):"")." ", 1, 'L');
            $setY=$pdf->GetY()-$setY;
            $setY2=$pdf->getY();

            $pdf->setXY(85, $pdf->getY()-$setY);

            $pdf->Cell(29, $setY, utf8_decode($preguntas->descripcion_r), 1, 0, 'C');

            $pdf->MultiCell(80, 10, utf8_decode($preguntas->valor).($bandera?str_repeat("\n",$saltos):"")." ", 1, 'L');
            $setY= $pdf->GetY();
            $pdf->setXY(10, $setY2 > $setY ? $setY2 : $setY);

            if($pdf->getY()>=250) {
                $pdf->AddPage();
            }

        }

        $pdf->Ln(35);

        $pdf->Cell(63, 5, utf8_decode('Resultado:'), 0, 2, 'L');
        $pdf->Ln(2);

            $pdf->MultiCell(170, 7, utf8_decode($resultadoCumple), 0, 'L');
        $pdf->Ln(5);
        $pdf->Cell(63, 5, utf8_decode('Observaciones y comentarios de la evaluación:'), 0, 2, 'L');
        $pdf->Ln(2);
        foreach ($resultadosCumplimiento as $cumplimiento)
        {
            $pdf->MultiCell(170, 7, utf8_decode($cumplimiento->comentario), 1, 'L');
        }
        $pdf->Ln(10);

        //FIRMA
        $pdf->Ln(15);

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(190, 5, utf8_decode('Nombre y firma del evaluador:'), 0, 0, 'C');
        $pdf->Ln(5);

            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(190, 5, utf8_decode($miembroComite->name), 0, 1, 'C');
        $pdf->Ln(7);
            $pdf->Cell(190, 5, utf8_decode('__________________________________'), '', 1, 'C');





        //$pdf->Cell(60,5, utf8_decode($miembroComite->name),0,0,'L');


        $pdf->Output();
        exit;
    }
    public function pdfinformetecnico($id)
    {
        $datos_informe=InvInforme::join("inv_tipo_informes","inv_informes.id_tipo_informe","=", "inv_tipo_informes.id_tipo_informe")
            ->where("id_informe", $id)
            ->select("inv_informes.*","inv_tipo_informes.descripcion")
            ->get();

        $actividades=InvInforme::join("inv_seguimiento_act","inv_informes.id_informe","=","inv_seguimiento_act.id_informe")
            ->join("inv_actividades","inv_seguimiento_act.id_actividad","=","inv_actividades.id_actividad")
            ->where("inv_informes.id_informe",$id)
            ->select("inv_informes.id_informe","inv_seguimiento_act.id_seguimiento_act","inv_actividades.id_actividad"
                ,"inv_actividades.descripcion","inv_actividades.etiqueta","inv_seguimiento_act.cantidad_lograda","inv_seguimiento_act.justificacion")
            ->get();
        //dd($actividades->all());

        $metas=InvInforme::join("inv_seguimiento_metas","inv_informes.id_informe","=","inv_seguimiento_metas.id_informe")
            ->join("inv_protprod","inv_seguimiento_metas.id_protprod","=","inv_protprod.id_protprod")
            ->join("inv_productose","inv_protprod.id_productoe","=","inv_productose.id_productose")
            ->where("inv_informes.id_informe",$id)
            ->select("inv_informes.id_informe","inv_seguimiento_metas.id_seguimiento_metas","inv_protprod.id_protprod","inv_productose.id_productose"
                ,"inv_productose.descripcion_pe","inv_seguimiento_metas.cantidad_lograda","inv_seguimiento_metas.documento","inv_seguimiento_metas.justificacion")
            ->get();
        //dd($metas->all());

        $protocolos=InvInforme::join("inv_protocolos","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->join("inv_investigadores","inv_protocolos.id_investigador","=","inv_investigadores.id_investigador")
            ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
            ->join("inv_lineas","inv_protocolos.id_linea","=","inv_lineas.id_linea")
            ->where("inv_informes.id_informe",$id)
            ->select("inv_informes.id_informe","inv_protocolos.id_protocolo","inv_investigadores.id_investigador","users.id"
                ,"users.name","users.email","inv_protocolos.clave_registro","inv_protocolos.resumen","inv_protocolos.f_inicio","inv_protocolos.f_fin"
                ,"inv_protocolos.titulo","inv_lineas.clave_linea")
            ->get();

        /*$inv_colaboradores=InvInforme::join("inv_protocolos","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->join("inv_colaboradores","inv_protocolos.id_protocolo","=","inv_colaboradores.id_protocolo")
            ->join("inv_investigadores","inv_colaboradores.id_investigador","=","inv_investigadores.id_investigador")
            ->join("users","inv_investigadores.id_usuario","=","users.id")
            ->where("inv_informes.id_informe",$id)
            ->get();

        $inv_colab_estudiantes=InvInforme::join("inv_protocolos","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->join("inv_investigador_estudiante","inv_protocolos.id_protocolo","=","inv_investigador_estudiante.id_protocolo")
            ->join("users","inv_investigador_estudiante.id_usuario","=","users.id")
            ->where("inv_informes.id_informe",$id)
            ->get();*/
        //dd($datos_informe->all());

        //Titulo
        $pdf = new PDF116Controller('P','mm','A4');
        //$pdf = new PDF116('P','mm','A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 9);

        //El ancho mide 190
        //El alto mide 270 maso
        //Establecer Y en cualquier valor: $pdf->SetY(270);

        //Institución
        $pdf->Ln(6);
        $pdf->Cell(0, 8, utf8_decode('INFORME TÉCNICO TRIMESTRAL'), 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Ln(4);
        foreach ($protocolos as $protocolo) {
            $pdf->MultiCell(0, 8, strtoupper(utf8_decode($protocolo->titulo)), 0, "C");
        }
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->SetFillColor(163,163,163);

        $pdf->Ln(4);
        foreach($datos_informe as $dato_informe) {
            $pdf->Cell(95, 8, utf8_decode('Periodo de informe: De '.\Carbon\Carbon::parse($dato_informe->periodo_inicio)->format('d-m-Y').' Hasta '.\Carbon\Carbon::parse($dato_informe->periodo_fin)->format('d-m-Y')), 0, 1, 'L');
        }

        $pdf->Ln(4);

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(0, 8, utf8_decode('METAS'), 0, 1, 'C');

        $pdf->SetFont('Arial', '', 7.5);

        //Metas datos

        if ($metas->isEmpty()) {
            $pdf->Cell(190, 8, utf8_decode('Sin metas registradas en este periodo'), 0, 1, 0);
        }
        else{
            $pdf->Ln(3);
            $cont = 1;
            foreach ($metas as $meta) {
                $meta->descripcion_pe = str_replace(array("\r", "\n"), '',$cont.' '.$meta->descripcion_pe);
                $meta->justificacion= str_replace(array("\r", "\n"), '', $meta->justificacion);
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->MultiCell(0, 7, utf8_decode($meta->descripcion_pe), 0, 'J');
                $pdf->SetY($pdf->gety());
                $pdf->SetFont('Arial', '', 7.5);
                $pdf->MultiCell(0, 7, utf8_decode($meta->justificacion),0, 'J');
                $pdf->SetY($pdf->gety());
                $cont ++;
            }
        }

        $pdf->Ln(3);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(0, 8, utf8_decode('ACTIVIDADES'), 0, 1, 'C');

        //Actividades datos
        $pdf->Ln(3);
        $cont1 = 1;
            foreach ($actividades as $act) {
                $act->descripcion = str_replace(array("\r", "\n"), '', $act->descripcion); // Quitar saltos de linea que contiene la cadena
                $act->justifiacion= str_replace(array("\r", "\n"), '', $act->justificacion);   //Justificación que está en inv_seguimiento_act
                $pdf->SetFont('Arial', 'B', 8);
                $pdf->MultiCell(0, 7, utf8_decode($cont1.' '.$act->descripcion), 0, 'J');
                $pdf->SetY($pdf->gety());
                $pdf->SetFont('Arial', '', 7.5);
                $pdf->MultiCell(0, 7, utf8_decode($act->justifiacion), 0, 'J');
                $pdf->SetY($pdf->gety());
                $cont1 ++;
            }
        $pdf->Output();
        exit;
        //B:Inferior  T:Superior  L:Derecha  R:Derecha
    }
    public function pdfprotocolovigencia($id)
    {
        $investigacion_g_protocolo = InvProtocolo::select('inv_protocolos.*')
            ->where('inv_protocolos.id_protocolo', $id)
            ->first();

        //dd($investigacion_g_protocolo);

        $justificaciones = InvProtocolo::select('inv_protocolos.solicitar_ampliacion')
            ->where('inv_protocolos.id_protocolo', $id)
            ->get();

        $investigadores = InvProtocolo::select('gnral_personales.nombre')
            ->join('inv_investigadores', 'inv_protocolos.id_investigador', '=', 'inv_investigadores.id_investigador')
            ->join('users', 'inv_investigadores.id_usuario', '=', 'users.id')
            ->join('gnral_personales', 'users.id', 'gnral_personales.tipo_usuario')
            ->where('inv_protocolos.id_protocolo', $id)
            ->get();
        //dd($investigadores);

        $id_investigador = $investigacion_g_protocolo->id_investigador;
        //dd($id_investigador);



        // Generar el PDF
        $pdf = new PDF118Controller('P','mm','A4');
        //$pdf->SetMargins(20,15,20);
        $pdf->AddPage();

        $pdf->Ln(10);

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(40, 5, utf8_decode('Investigador:'), 0, 0, 'L');
        $pdf->Ln(5);
        foreach ($investigadores as $investigador) {
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(50, 5, utf8_decode($investigador->nombre), 0, 1, 'L');
        }

        $pdf->Ln(5);

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(40, 5, utf8_decode('Proyecto:'), 0, 0, 'L');
        $pdf->Ln(5);

        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(50, 5, utf8_decode($investigacion_g_protocolo->titulo), 0, 1, 'L');


        $pdf->Ln(5);

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(40, 5, utf8_decode('Justificacion:'), 0, 0, 'L');
        $pdf->Ln(5);
        foreach ($justificaciones as $justificacion) {
            $pdf->SetFont('Arial', '', 9);
            //$pdf->Cell(50, 5, utf8_decode($justificacion->solicitar_ampliacion), 0, 1, 'L');
            $pdf->MultiCell(0, 5, utf8_decode($justificacion->solicitar_ampliacion), 0, 'J');
        }

        //HEREDAR CRONOGRAMA DE ACTIVIDADES PERO NO SE COMO XD

        //FIRMA
        $pdf->Ln(25);

        $pdf->Cell(190, 5, utf8_decode('__________________________________'), '', 1, 'C');
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(190, 5, utf8_decode('Atentamente'), 0, 0, 'C');
        $pdf->Ln(5);
        foreach ($investigadores as $investigador) {
            $pdf->SetFont('Arial', '', 9);
            $pdf->Cell(190, 5, utf8_decode($investigador->nombre), 0, 1, 'C');
        }

        $pdf->AddPage();




        //pdf(InvProtocolo $investigacion_g_protocolo);

        $sNombres = InvProtocolo::select('gnral_personales.nombre')
            ->join('inv_investigadores', 'inv_protocolos.id_investigador', '=', 'inv_investigadores.id_investigador')
            ->join('users', 'inv_investigadores.id_usuario', '=', 'users.id')
            ->join('gnral_personales', 'users.id', '=', 'gnral_personales.tipo_usuario')
            ->where('inv_protocolos.id_investigador', $id_investigador)
            ->get();



        //return $investigacion_g_protocolo;
        $actividades = InvActividad::all();
        $actividades_por_mes = $investigacion_g_protocolo->actividadesPorMeses;
        $actividades_list = $investigacion_g_protocolo->actividades()->get();
        //dd($actividades->pluck("descripcion"));
        $breadcrumbs = [
            ['link' => 'investigacion-g-protocolo', 'name' => 'Protocolos'],
            ['name' => $investigacion_g_protocolo->titulo],
        ];
        $id_protocolo = $investigacion_g_protocolo;
        $datos=collect([]);

        $starYear=$investigacion_g_protocolo->f_inicio->format('Y');
        $endYear=$investigacion_g_protocolo->f_fin->format('Y');
        for($i=$starYear;$i<=$endYear;$i++)
        {
            $actividades=InvActividad::whereYear("f_inicial",$i)
                ->where("id_protocolo",$investigacion_g_protocolo->id_protocolo)
                ->orderBy('f_inicial')
                ->select("f_inicial",'descripcion','monto_solicitado','colaboracion')
                ->selectRaw("month(f_inicial) as mes")
                ->get();

            $productos=InvProtProd::join("inv_productose","inv_protprod.id_productoe","inv_productose.id_productose")
                ->whereYear("inv_protprod.fecha",$i)
                ->where("id_protocolo",$investigacion_g_protocolo->id_protocolo)
                ->orderBy('fecha')->select('descripcion_pe','estado','inv_protprod.monto_solicitado')->selectRaw("month(fecha) as mes")->get();
            $datos->push(["year"=>$i,"actividades"=>$actividades,"productos"=>$productos]);
        }
        $count_act = 0;
        foreach ($actividades_por_mes as $mes)
            if($mes['numero_actividades']>0)
                $count_act++;


        //dd($montos_solicitados);
        //Titulo

        $pdf->SetFont('Arial', 'B', 7.5);

        $pdf->Ln(5);
        $pdf->Cell(0, 5, utf8_decode('CRONOGRAMA DE ACTIVIDADES PARA PROYECTO DE INVESTIGACIÓN DEL TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'),0,11,'C');

        //Info
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->Cell(0, 5,utf8_decode("Nombre del Proyecto: ".$investigacion_g_protocolo->titulo), 0, 11);
        //$pdf->Cell(0, 5, utf8_decode("Docente: ".$investigacion_g_protocolo->investigadorResponsable->user->name), 0, 11);
        $primerNombre = $sNombres->first();
        $pdf->Cell(0, 5, utf8_decode("Docente: " . $primerNombre->nombre), 0, 11);
        $pdf->Cell(0, 5,"Fecha de inicio: ". $investigacion_g_protocolo->f_inicio->format('d-m-Y'),0,11);
        $pdf->Cell(0, 5,utf8_decode("Fecha de término: "). $investigacion_g_protocolo->f_fin->format('d-m-Y'), 0, 11);


        $pdf->Cell(0, 5,$count_act==0 ? 'Sin actividades':($count_act==(count($actividades_por_mes))?'Actividades':'Nota: hay meses sin actividades planeadas'), 0, 11);

        //Cronograma

        $pdf->SetFont('Arial', 'B', 7.5);
        foreach ($datos as $dat) {


            $pdf->Cell(0, 5, utf8_decode("AÑO: " . $dat['year']), 0, 11, 'C');

            $pdf->Ln(5);
            $pdf->Cell(0, 5, utf8_decode("Sección I. Programa de actividades, calendarización y presupuesto solicitado"), 1, 0, 'C', 0);


            $pdf->Ln(5);
            $pdf->cell(8, 5, "N.P.", 1, 0, 0);
            $pdf->cell(40, 5, utf8_decode("Actividades"), 1, 0, 0);


            //meses
            $pdf->Cell(9, 5, 'Ene', 1, 0, 0);
            $pdf->Cell(9, 5, 'Feb', 1, 0, 0);
            $pdf->Cell(9, 5, 'Mar', 1, 0, 0);
            $pdf->Cell(9, 5, 'Abr', 1, 0, 0);
            $pdf->Cell(9, 5, 'May', 1, 0, 0);
            $pdf->Cell(9, 5, 'Jun', 1, 0, 0);
            $pdf->Cell(9, 5, 'Jul', 1, 0, 0);
            $pdf->Cell(9, 5, 'Ago', 1, 0, 0);
            $pdf->Cell(9, 5, 'Sep', 1, 0, 0);
            $pdf->Cell(9, 5, 'Oct', 1, 0, 0);
            $pdf->Cell(9, 5, 'Nov', 1, 0, 0);
            $pdf->Cell(9, 5, 'Dic', 1, 0, 0);
            $pdf->Cell(34, 5, 'Monto Solicitado', 1, 0, 'C');

            $index = 1;
            foreach ($dat['actividades'] as $actividad) {


                $index % 2 == 1 ? $pdf->SetFillColor(253, 242, 208) : $pdf->SetFillColor(255, 255, 255);

                $pdf->Ln(5);

                $pdf->setX($pdf->getX() + 8);
                $setY = $pdf->getY();
                $pdf->multiCell(40, 5, utf8_decode($actividad->descripcion), 1, 0, $index % 2 == 1);
                $setY = $pdf->getY() - $setY;


                $pdf->setXY(10, $pdf->getY() - $setY);
                $pdf->cell(8, $setY, $index, 1, 0, 0, $index % 2 == 1);       // Index enumerado
                $pdf->setX(58);

                for ($i = 1; $i <= 12; $i++) {
                    $i == $actividad->mes && $actividad->colaboracion == 1 ? $pdf->setFillColor(135, 180, 61) : ($i == 2 || $i == 5 || $i == 8 || $i == 11 ? $pdf->setFillColor(251, 231, 163) : ($index % 2 == 1 ? $pdf->setFillColor(253, 242, 208) : $pdf->setFillColor(255, 255, 255)));

                    $pdf->Cell(9, $setY, ($i == $actividad->mes ? 'X' : ''), 1, 0, 'C', true);
                }
                $pdf->Cell(34, $setY, $actividad->monto_solicitado, 1, 0, 'C', $index % 2 == 1);
                $pdf->setY($pdf->getY() + $setY - 5);
                $index++;

                if ($pdf->getY() >= 235)
                    $pdf->AddPage();
            }

            $pdf->Ln(20);
            //productos Esperados
            $pdf->Cell(0, 5, utf8_decode("Sección II. Productos de la Investigación"), 1, 0, 'C', 0);
            $pdf->Ln(5);

            $pdf->cell(8, 5, "N.P.", 1, 0, 0);
            $pdf->cell(40, 5, utf8_decode("Productos de la investigación"), 1, 0, 0);

            //meses
            $pdf->Cell(9, 5, 'Ene', 1, 0, 0);
            $pdf->Cell(9, 5, 'Feb', 1, 0, 0);
            $pdf->Cell(9, 5, 'Mar', 1, 0, 0);
            $pdf->Cell(9, 5, 'Abr', 1, 0, 0);
            $pdf->Cell(9, 5, 'May', 1, 0, 0);
            $pdf->Cell(9, 5, 'Jun', 1, 0, 0);
            $pdf->Cell(9, 5, 'Jul', 1, 0, 0);
            $pdf->Cell(9, 5, 'Ago', 1, 0, 0);
            $pdf->Cell(9, 5, 'Sep', 1, 0, 0);
            $pdf->Cell(9, 5, 'Oct', 1, 0, 0);
            $pdf->Cell(9, 5, 'Nov', 1, 0, 0);
            $pdf->Cell(9, 5, 'Dic', 1, 0, 0);
            $pdf->Cell(34, 5, 'Monto solicitado', 1, 0, 0);

            $index = 1;
            foreach ($dat['productos'] as $producto) {
                if ($producto->estado) {
                    $index % 2 == 1 ? $pdf->SetFillColor(228, 239, 220) : $pdf->SetFillColor(255, 255, 255);

                    $pdf->Ln(5);
                    $pdf->setX($pdf->getX() + 8);
                    $setY = $pdf->getY();
                    $pdf->multiCell(40, 5, utf8_decode($producto->descripcion_pe), 1, 'L', true);
                    $setY = $pdf->getY() - $setY;


                    $pdf->setXY(10, $pdf->getY() - $setY);
                    $pdf->cell(8, $setY, $index, 1, 0, 0, true);
                    $pdf->setX(58);

                    for ($i = 1; $i <= 12; $i++) {
                        $pdf->Cell(9, $setY, ($i == $producto->mes ? 'X' : ''), 1, 0, 'C', true);
                    }


                    $pdf->Cell(34, $setY, ($producto->monto_solicitado), 1, 0, 'C', true);


                    $pdf->setY($pdf->getY() + $setY - 5);
                    $index++;

                }
            }
            $pdf->Ln(20);
        }

        $pdf->Output();
        exit;

    }

    public function pdfEvaluacionProtocolo($id){

        //AREA DE CONSULTAS, juasjuas
        $protocolos = InvProtocolo::where('inv_protocolos.id_protocolo',$id)->first();
        //dd($protocolos);
        $investigador = GnralPersonal::join('users','gnral_personales.tipo_usuario','=','users.id')
            ->join('inv_investigadores','users.id','=','inv_investigadores.id_usuario')
            ->join('inv_protocolos','inv_investigadores.id_investigador','=','inv_protocolos.id_investigador')
            ->where('inv_protocolos.id_protocolo',$id)
            ->select('gnral_personales.nombre')
            ->first();
        //dd($investigador);
        $f_evaluacion_prot = InvEvaluacion::with(['resultado'])
            ->join('inv_protocolos','inv_evaluaciones.id_protocolo','=','inv_protocolos.id_protocolo')
            ->where('inv_protocolos.id_protocolo',$id)
            ->first();
        //dd($f_evaluacion_prot->resultado);
        $evaluaciones = InvAspeval::with(['aspecto','valor'])
                                    //Con el with me traigo la información de los otros modelos que se relacionan para asi ya no hacer mas consultas
                                    //los datos de estos modelos solo son cargados hasta que intento acceder a ellos
            ->join('inv_evaluaciones','inv_aspeval.id_evaluacion','=','inv_evaluaciones.id_evaluacion')
            ->join('inv_protocolos','inv_evaluaciones.id_protocolo','=','inv_protocolos.id_protocolo')
            ->where('inv_protocolos.id_protocolo',$id)
            ->select('inv_aspeval.*')
            ->get();
        //dd($evaluaciones[0]->aspecto);
        $evaluador = GnralPersonal::join('users','gnral_personales.tipo_usuario','=','users.id')
            ->join('inv_investigadores','users.id','=','inv_investigadores.id_usuario')
            ->join('inv_comite','inv_investigadores.id_investigador','=','inv_comite.id_investigador')
            ->join('inv_evaluaciones','inv_comite.id_comite','=','inv_evaluaciones.id_comite')
            ->where('inv_evaluaciones.id_protocolo',$id)
            ->select('gnral_personales.nombre')
            ->first();
        //dd($evaluador);

        //Se crea una instancia de la clase si k si
        $pdf = new PDF118Controller('P','mm','A4');
        //$pdf = new PDF116('P','mm','A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 10);

        //El ancho mide 190
        //El alto mide 270 maso
        //Establecer Y en cualquier valor: $pdf->SetY(270);

        //Titulo de documento, awilson
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Ln(2);
        $pdf->Cell(0, 8, utf8_decode('FORMATO PARA EVALUACIÓN DE PROTOCOLOS DE INVESTIGACIÓN'), 0, 1, 'C');

        //Información del documento
        $pdf->SetFont('Arial', '', 9);
        $pdf->Ln(4);
        $pdf->MultiCell(0, 7, utf8_decode('Título de proyecto: '.($protocolos->titulo)), 0, "L");
        $pdf->MultiCell(0, 7, utf8_decode('Nombre del investigador: '.($investigador->nombre)), 0, "L");
        $pdf->MultiCell(0, 7, utf8_decode('Periodo de vigencia del proyecto: '.($protocolos->f_inicio->format('d/m/Y')).' al '.($protocolos->f_fin->format('d/m/Y'))), 0, "L");
        $fecha = new \DateTime($f_evaluacion_prot->fecha);
        $f_evaluacion_prot->fecha = $fecha->format('d/m/Y');
        $pdf->MultiCell(0, 7, utf8_decode('Fecha de evaluación: '.($f_evaluacion_prot->fecha)), 0, "L");
        $pdf->Ln(1);

        $pdf->SetFont('Arial', 'IB', 9);
        $pdf->MultiCell(0, 7, utf8_decode('Estructura del protocolo'), 0, "L");

        //Encabezado de tabla
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Ln(3);
        $pdf->SetFillColor(163, 163, 163);
        $pdf->Cell(70, 10, utf8_decode(''), 1, 0, 'C', true);
        $pdf->Cell(30, 10, utf8_decode('SI/NO/NO APLICA'), 1, 0, 'C', true);
        $pdf->Cell(90, 10, utf8_decode('COMENTARIOS'), 1, 1, 'C', true);

        //Información de la tabla con funciones para que se adapte el tamaño de las celdas dependiendo del largo del texto
        $pdf->SetFont('Arial', '', 9);
        foreach($evaluaciones as $evaluacion){
            $logDescripcion_a = $pdf->NbLines(70,$evaluacion->aspecto->descripcion_a);
            $logComentario = $pdf->NbLines(90,$evaluacion->comentario);

            $bandera=$logDescripcion_a>$logComentario;
            $saltos=$bandera?$logDescripcion_a-$logComentario:$logComentario-$logDescripcion_a;

            $setY=$pdf->getY();

            $pdf->MultiCell(70,10,utf8_decode($evaluacion->aspecto->descripcion_a).(!$bandera?str_repeat("\n",$saltos):"")." ",1,'L');
            $setY=$pdf->GetY()-$setY;
            $setY2=$pdf->getY();

            $pdf->setXY(80, $pdf->getY()-$setY);

            $pdf->Cell(30,$setY,utf8_decode($evaluacion->valor->descripcion_v),1,0,'C');

            $pdf->MultiCell(90,10,utf8_decode($evaluacion->comentario).($bandera?str_repeat("\n",$saltos):"")." ",1,'L');
            $setY= $pdf->GetY();
            $pdf->setXY(10, $setY2 > $setY ? $setY2 : $setY);

            if($pdf->getY()>=250) {
                $pdf->AddPage();
                $pdf->Ln(3);
            }
        }

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Ln(4);
        $pdf->Cell(0,10,utf8_decode('RESULTADO DE LA EVALUACIÓN.'),0,1,'l');
        $pdf->SetFont('Arial', 'BU', 9);
        $pdf->Ln(-1);
        $pdf->Cell(0,7,utf8_decode($f_evaluacion_prot->resultado->descripcion_r),0,1,'l');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Ln(4);
        $pdf->Cell(0,10,utf8_decode('COMENTARIOS.'),'LTR',1,'l');
        $pdf->SetFont('Arial', '', 9);
        $pdf->MultiCell(0,10,utf8_decode($f_evaluacion_prot->comentario),'LRB','J');

        $pdf->Ln(18);
        $pdf->Cell(60,10,utf8_decode('Nombre y firma del evaluador:'),0,0,'l');
        $pdf->SetFont('Arial', 'U', 9);
        $pdf->Cell(80,10,utf8_decode('            '.$evaluador->nombre.'           '),0,1,'l');

        $pdf->Output();
        exit;
        //B:Inferior  T:Superior  L:Derecha  R:Derecha
    }


    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * @param PDF116Controller $pdf
     * @return void
     */
    public function funcionencabezado(PDF116Controller $pdf): void
    {
        $pdf->Cell(29, 8, utf8_decode('Cantidad programada:'), 1, 0, 'C', true);
        $pdf->Cell(28, 8, utf8_decode('Cantidad lograda:'), 1, 0, 'C', true);
        $pdf->Cell(40, 8, utf8_decode('Documento de comprobación:'), 1, 1, 'C', true);
    }


}
