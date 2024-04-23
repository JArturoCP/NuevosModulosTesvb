<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\PDF\PDF;
use App\Http\Controllers\Controller;
use App\Models\investigacion\InvInforme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\In;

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
        dd($protocolo->all());

        /*Titulo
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
        exit;*/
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
