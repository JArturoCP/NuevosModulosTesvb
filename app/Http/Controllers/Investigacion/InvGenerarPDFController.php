<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\PDF\PDF;
use App\Http\Controllers\Controller;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvProtocolo;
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
        $datos_informe=InvInforme::join("inv_tipo_informes","inv_informes.id_tipo_informe","=", "inv_tipo_informes.id_tipo_informe")
            ->where("id_informe", $id)
            ->select("inv_informes.*","inv_tipo_informes.descripcion")
            ->get();

        $actividades=InvInforme::join("inv_seguimiento_act","inv_informes.id_informe","=","inv_seguimiento_act.id_informe")
            ->join("inv_actividades","inv_seguimiento_act.id_actividad","=","inv_actividades.id_actividad")
            ->where("inv_informes.id_informe",$id)
            ->select("inv_informes.id_informe","inv_seguimiento_act.id_seguimiento_act","inv_actividades.id_actividad"
                ,"inv_actividades.descripcion","inv_seguimiento_act.cantidad_lograda","inv_seguimiento_act.documento")
            ->get();

        $metas=InvInforme::join("inv_seguimiento_metas","inv_informes.id_informe","=","inv_seguimiento_metas.id_informe")
            ->join("inv_protprod","inv_seguimiento_metas.id_protprod","=","inv_protprod.id_protprod")
            ->join("inv_productose","inv_protprod.id_productoe","=","inv_productose.id_productose")
            ->where("inv_informes.id_informe",$id)
            ->select("inv_informes.id_informe","inv_seguimiento_metas.id_seguimiento_metas","inv_protprod.id_protprod","inv_productose.id_productose"
                ,"inv_productose.descripcion_pe","inv_seguimiento_metas.cantidad_lograda","inv_seguimiento_metas.documento")
            ->get();

        $protocolo=InvInforme::join("inv_protocolos","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->join("inv_investigadores","inv_protocolos.id_investigador","=","inv_investigadores.id_investigador")
            ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
            ->join("inv_lineas","inv_protocolos.id_linea","=","inv_lineas.id_linea")
            ->where("inv_informes.id_informe",$id)
            ->select("inv_informes.id_informe","inv_protocolos.id_protocolo","inv_investigadores.id_investigador","users.id"
                ,"users.name","users.email","inv_protocolos.clave_registro","inv_protocolos.resumen","inv_protocolos.f_inicio","inv_protocolos.f_fin"
                ,"inv_protocolos.titulo","inv_lineas.clave_linea")
            ->get();

        $inv_colaboradores=InvInforme::join("inv_protocolos","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->join("inv_colaboradores","inv_protocolos.id_protocolo","=","inv_colaboradores.id_protocolo")
            ->join("inv_investigadores","inv_colaboradores.id_investigador","=","inv_investigadores.id_investigador")
            ->join("users","inv_investigadores.id_usuario","=","users.id")
            ->where("inv_informes.id_informe",$id)
            ->get();

        $inv_colab_estudiantes=InvInforme::join("inv_protocolos","inv_informes.id_protocolo","=","inv_protocolos.id_protocolo")
            ->join("inv_investigador_estudiante","inv_protocolos.id_protocolo","=","inv_investigador_estudiante.id_protocolo")
            ->join("users","inv_investigador_estudiante.id_usuario","=","users.id")
            ->where("inv_informes.id_informe",$id)
            ->get();
        //dd($inv_colaboradores->all());

        //Titulo
        $pdf = new PDF('P','mm','A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 7.5);

        $pdf->Ln(5);

        //Info
        $pdf->SetFont('Arial', '', 7.5);
        $x=$pdf->GetX()+50;
        $y=$pdf->GetY();
        $pdf->MultiCell(50,5,utf8_decode("Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ab adipisci aliquid architecto beatae commodi dignissimos dolorum fuga iusto officia omnis praesentium quas quasi repellat similique, voluptas. Iste praesentium reiciendis vitae."),1,'C');
        //$y=$pdf->GetY();

        //  $pdf->SetY($y);
        $pdf->SetX($x);

        $pdf->Cell(100,5,utf8_decode("Fecha de elaboración"),1,0,'C');
        $pdf->ln();
        $pdf->Cell(100,5,utf8_decode("Fecha de elaboración"),1,1,'C');

        $pdf->Cell(10,5,"np",1,1,'C');
        for($i=1; $i<10; $i++)
            $pdf->Cell(10,5,$i,1,1,'C');

        $pdf->Output();
        exit;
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

        $fechaEvaluacion = InvAsignaInforme::where('id_asigna_informes', $id)->value('created_at');
        $fechaEvaluacion = date('Y-m-d', strtotime($fechaEvaluacion));

        //  Obtener el periodo de envío
        $fechaActual = now()->toDateString();
        $periodo = InvPeriodoEnvioInf::where('fecha_inicio', '<=', $fechaActual)
            ->where('fecha_fin', '>=', $fechaActual)
            ->first(['fecha_inicio', 'fecha_fin']);

        // Formatear el periodo de envío
        $fechaInicio = Carbon::parse($periodo->fecha_inicio)->isoFormat('MMMM');
        $fechaFin = Carbon::parse($periodo->fecha_fin)->isoFormat('MMMM YYYY');
        $periodoEvaluacion = $fechaInicio . '-' . $fechaFin;





        //dd($resultadosCumplimiento);


        // Generar el PDF
        $pdf = new PDF('P','mm','A4');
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
            $pdf->Cell(50, 5, utf8_decode($titulo->titulo), 0, 1, 'L');
        }

        $pdf->Ln(2);

        $pdf->Cell(40, 5, utf8_decode('Nombre del investigador:'), 0, 0, 'L');
        foreach ($nombreInvestigador as $investigador)
        {
            $pdf->Cell(50, 5, utf8_decode($investigador->name), 0, 1, 'L');
        }

        $pdf->Ln(2);
        $pdf->Cell(40, 5, 'Periodo a evaluar:', 0, 0, 'L');
        $pdf->Cell(63, 5, utf8_decode($periodoEvaluacion), 0, 1, 'L');

        $pdf->Ln(2);
        $pdf->Cell(40, 5, utf8_decode('Fecha de evaluación:'), 0, 0, 'L');
        $pdf->Cell(63, 5, utf8_decode($fechaEvaluacion), 0, 1,'L');

        $pdf->Ln(8);
        $pdf->Cell(50, 5, 'INFORME TRIMESTRAL', 0, 1, 'L');

        $pdf->Ln(8);

        $pdf->Cell(63, 10, utf8_decode('Criterios de evalución'), 1, 0, 'C');

        $pdf->Cell(63, 10, utf8_decode('Si/No'), 1, 0, 'C');

        $pdf->Cell(63, 10, utf8_decode('Comentarios'), 1, 1, 'C');

        $valorY= $pdf->GetY();
        $valorY2= $pdf->GetY();
        //dd($valorY);
        foreach ($preguntasInforme as $preguntas)
        {
            $setY=$pdf->getY();

            $pdf->MultiCell(63, 10, utf8_decode($preguntas->descripcion), 1, 'L');
            $setY=$pdf->GetY()-$setY;
            $setY2=$pdf->getY();

            $pdf->setXY(73, $pdf->getY()-$setY);

            $pdf->Cell(63, $setY, utf8_decode($preguntas->descripcion_r), 1, 0, 'C');


            $pdf->MultiCell(63, 10, utf8_decode($preguntas->valor), 1, 'C');
            $setY= $pdf->GetY();

            $pdf->setXY(10, $setY2 > $setY ? $setY2 : $setY);
        }


        $pdf->Ln(55);

        $pdf->Cell(63, 5, 'Resultado:', 0, 2, 'L');



        foreach ($resultadosCumplimiento as $cumplimiento)
        {
            $pdf->MultiCell(170, 7, utf8_decode($cumplimiento->comentario), 1, 'L');
        }
        $pdf->Ln(15);
        $pdf->Cell(63, 5, 'Nombre y firma del evaluador:', 0, 0, 'L');


        $pdf->Output();
        exit;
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
}
