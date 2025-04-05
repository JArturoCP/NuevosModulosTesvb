<?php

namespace App\Http\Controllers\Investigacion;


use App\Http\Controllers\PDF\PDF;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvInforme;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Codedge\Fpdf\Fpdf\Fpdf;
use App\Models\User;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvProtprod;

class InvActividadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Ver-Actividad|crear-Actividad|Editar-Actividad|Borrar-Actividad',['only' => ['index']]);
        /*$this->middleware('permission:Crear-Actividad', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Actividad', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Actividad', ['only' => ['destroy']]);*/
    }


    public function index()
    {
        $actividades = InvActividad::all();
        $protocolos = InvProtocolo::all();

        return view('investigacion.actividades.index',compact('actividades'));
    }
    // Cabecera de página
    /*function Header()
    {
        $pdf = new Fpdf('P','mm','A4');
        // Logo
        $pdf->Image('images/3.png',20,8,170);
        // Arial bold 15
        $pdf->SetFont('Arial','B',15);
        // Movernos a la derecha
        $pdf->Cell(80);
        // Título
        $pdf->Cell(30,10,'Title',1,0,'C');
        // Salto de línea
        $pdf->Ln(20);
        return view('investigacion-g-pdf.protocolo');
    }
    // Pie de página
    function Footer()
    {
        $pdf = new Fpdf('P','mm','A4');
        // Posición: a 1,5 cm del final
        $pdf->SetY(-15);
        // Arial italic 8
        $pdf->SetFont('Arial', 'B', 8);
        // Número de página
        $pdf->Cell(0,10,'FO-TESVB-114 V.0 04/11/2021 ',0,0,'C');
        return view('investigacion-g-pdf.protocolo');
    }*/
    public function pdf(InvProtocolo $investigacion_g_protocolo)   //Linea con un pns
    {
        $id_investigador = $investigacion_g_protocolo->id_investigador;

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
                ->where("f_final","<=",$investigacion_g_protocolo->f_fin)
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
        //dd($actividades);

        $count_act = 0;
        foreach ($actividades_por_mes as $mes)
            if($mes['numero_actividades']>0)
                $count_act++;

        //dd($montos_solicitados);
        //Titulo
        $pdf = new PDF('L','mm','A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 7.5);

        $pdf->Ln(5);
        $pdf->Cell(0, 5, utf8_decode('CRONOGRAMA DE ACTIVIDADES PARA PROYECTO DE INVESTIGACIÓN DEL TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'),0,11,'C');

        //Info
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->Cell(0, 5,utf8_decode("Nombre del Proyecto: ".$investigacion_g_protocolo->titulo), 0, 11);
        //$pdf->Cell(0, 5, utf8_decode("Docente: ".$investigacion_g_protocolo->investigadorResponsable->user->name), 0, 11);
        $primerNombre = $sNombres->first();
        $pdf->Cell(0, 5, utf8_decode("Nombre del docente: " . $primerNombre->nombre), 0, 11);
        $pdf->Cell(0, 5,"Fecha de inicio: ". $investigacion_g_protocolo->f_inicio->format('d-m-Y'),0,11);
        $pdf->Cell(0, 5,utf8_decode("Fecha de término: "). $investigacion_g_protocolo->f_fin->format('d-m-Y'), 0, 11);

        //$pdf->Cell(0, 5,$count_act==0 ? 'Sin actividades':($count_act==(count($actividades_por_mes))?'Actividades':'Nota: hay meses sin actividades planeadas'), 0, 11);
        //Cronograma
        $pdf->SetFont('Arial', 'B', 7.5);

        foreach ($datos as $dat) {
            $pdf->Cell(0, 5, utf8_decode("AÑO: ".$dat['year']), 0, 11, 'C');

            $pdf->Ln(5);
            $pdf->Cell(0, 5,utf8_decode("Sección I. Programa de actividades, calendarización y presupuesto solicitado"), 1, 0,'C',0);

            $pdf->Ln(5);
            $pdf->cell(8,5,"N.P.",1,0,0);
            $pdf->cell(127,5,utf8_decode("Actividades"),1,0,0);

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

            $index=1;
            foreach ($dat['actividades'] as $actividad)
            {
                $index%2==1?$pdf->SetFillColor(253,242,208):$pdf->SetFillColor(255,255,255);

                $pdf->Ln(5);

                $pdf->setX($pdf->getX()+8);
                $setY=$pdf->getY();
                $pdf->multiCell(127,5,utf8_decode($actividad->descripcion),1,0,$index%2==1);
                $setY=$pdf->getY()-$setY;

                $pdf->setXY(10,$pdf->getY()-$setY);
                $pdf->cell(8,$setY,$index,1,0,0,$index%2==1);       // Index enumerado
                $pdf->setX(145);

                for($i=1;$i<=12;$i++) {
                    $i==$actividad->mes&&$actividad->colaboracion==1?$pdf->setFillColor(135,180,61):($i==2||$i==5||$i==8||$i==11?$pdf->setFillColor(251,231,163):($index%2==1?$pdf->setFillColor(253,242,208):$pdf->setFillColor(255,255,255)));
                    $pdf->Cell(9, $setY, ($i==$actividad->mes?'X':''), 1, 0, 'C',true);
                }

                $pdf->Cell(34, $setY, $actividad->monto_solicitado, 1, 0, 'C',$index%2==1);
                $pdf->setY($pdf->getY()+$setY-5);
                $index++;

                if($pdf->getY()>=160)      //235
                    $pdf->AddPage();
            }

            $pdf->Ln(20);
            //productos Esperados
            $pdf->Cell(0, 5,utf8_decode("Sección II. Productos de la Investigación"), 1, 0,'C',0);
            $pdf->Ln(5);

            $pdf->cell(8,5,"N.P.",1,0,0);
            $pdf->cell(127,5,utf8_decode("Productos de la investigación"),1,0,0);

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

            $index=1;
            foreach ($dat['productos'] as $producto)
            {
                if($producto->estado) {
                    $index%2==1?$pdf->SetFillColor(228,239,220):$pdf->SetFillColor(255,255,255);

                    $pdf->Ln(5);
                    $pdf->setX($pdf->getX() + 8);
                    $setY = $pdf->getY();
                    $pdf->multiCell(127, 5, utf8_decode($producto->descripcion_pe), 1, 'L',true);
                    $setY = $pdf->getY() - $setY;

                    /*if($pdf->getY() > $setY)
                        $setY = $pdf->getY() - $setY;
                    else
                        $setY = $pdf->getY() - $setY;*/

                    $pdf->setXY(10, $pdf->getY() - $setY);
                    $pdf->cell(8, $setY, $index, 1, 0, 0,true);
                    $pdf->setX(145);

                    for ($i = 1; $i <= 12; $i++) {
                        $pdf->Cell(9, $setY, ($i == $producto->mes ? 'X' : ''), 1, 0, 'C',true);
                    }

                    $pdf->Cell(34, $setY,$producto->monto_solicitado,1, 0,'C', true);

                    $pdf->setY($pdf->getY() + $setY - 5);
                    $index++;

                    if($pdf->getY()>=160)
                        $pdf->AddPage();
                }
            }

            $pdf->Ln(20);

        }
// Posición: a 1,5 cm del final

        // Arial italic 8
        $pdf->Output();
        exit;


    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        // Obtener el protocolo desde la base de datos por su ID
        $protocolo = InvProtocolo::find($id);

        // Retornar la vista con el protocolo (que incluye la fecha de inicio)
        return view('investigacion.actividades.create', compact('protocolo'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($request->all());
        /** Fecha de inicio y fin de un protocolo para vaidar que las fechas de la actividad se encuentre dentro del rango */
        $protocolo = InvProtocolo::find($request->id_protocolo);
        //dd($protocolo);

        $request->request->add(['fecha_inicio_protocolo' => $protocolo->f_inicio,
                                'fecha_fin_protocolo' => $protocolo->f_fin,
                                'fecha_solicitud_protocolo' => $protocolo->fecha_ampliacion]);
        //$request->f_final = "2026-07-24";
        //$request->merge(['f_final' => '2026-07-24']);
        //dd($request->all());

        //Esto se hace para que cuando el protocolo esté en estado 15, por medio de validaciones del modelo no me permita
        //agregar actividades que no coincidan con las fechas del protocolo, es decir para que si extiendo la vigencia
        //del protocolo, solo me deje insertar actividades dentro de la vigencia que se extendió, y viceversa con rules y rules2
        //Hace falta hacer lo mismo con metas
        if($protocolo->estado == 14)
            request()->validate(InvActividad::$rules2);
        else
            request()->validate(InvActividad::$rules);

        $datosActividades = request()->except('_token','mode','fecha_inicio_protocolo', 'fecha_fin_protocolo','fecha_solicitud_protocolo', 'mes');

        InvActividad::create($datosActividades);
        Toastr::success('Actividad guardada correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function show(InvActividad $InvActividad)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function edit(InvActividad $actividade)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvActividad $investigacion_g_actividad)
    {
        /** Fecha de inicio y fin de un protocolo para vaidar que las fechas de la actividad se encuentre dentro del rango */
        $protocolo = $investigacion_g_actividad->protocolo;
        $request->request->add(['fecha_inicio_protocolo' => $investigacion_g_actividad->protocolo->f_inicio->format('Y-m-d'),
                                'fecha_fin_protocolo' => $investigacion_g_actividad->protocolo->f_fin->format('Y-m-d')]);


        (request()->validate(InvActividad::$rules));

        $datosActividad = request()->except('_token','_method','id_actividad','fecha_inicio_protocolo', 'fecha_fin_protocolo');

        $investigacion_g_actividad->update($datosActividad);

        Toastr::success('Actividad editada correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvActividad $investigacion_g_actividad)
    {
       // dd($investigacion_g_actividad);

        if($investigacion_g_actividad->informeProtocolo() == null ){
          //  dd($investigacion_g_actividad->informeProtocolo());
            $investigacion_g_actividad->delete();
            Toastr::success('Actividad eliminada correctamente','Exito');
        }
        else
            Toastr::warning('La actividad no puede ser eliminado, ya que se encuentran registrada en un reporte.');

        return redirect()->back();
    }

    public function actividades(InvProtocolo $investigacion_g_protocolo){

        //dd($investigacion_g_protocolo);
        //dd($investigacion_g_protocolo->actividadesPorMeses);
        $actividades_por_mes = collect($investigacion_g_protocolo->actividadesPorMeses);

        if($investigacion_g_protocolo->estado == 14 && $investigacion_g_protocolo->fecha_ampliacion)
            $f_fin_prot = $investigacion_g_protocolo->fecha_ampliacion->format('Y-m-d');
        else
            $f_fin_prot = $investigacion_g_protocolo->f_fin->format('Y-m-d');

        $actividades_por_mes = $actividades_por_mes->map(function ($actividad) use ($f_fin_prot) {
            if ($actividad['f_fin'] > $f_fin_prot)
                $actividad['f_fin'] = $f_fin_prot;
            return $actividad;
        });

        //dd($actividades_por_mes);





        $actividades_list = $investigacion_g_protocolo->actividades()->get();
        $actividades_lista = $investigacion_g_protocolo->actividades()->get();
        //dd($actividades->pluck("descripcion"));

        $breadcrumbs = [
            ['link' => 'investigacion-g-protocolo', 'name' => 'Protocolos'],
            ['name' => $investigacion_g_protocolo->titulo],
        ];
        return view('investigacion.actividades.actividades-protocolo',
                    ['protocolo' => $investigacion_g_protocolo,'breadcrumbs' => $breadcrumbs,
                    'actividades' => $investigacion_g_protocolo->actividades,
                    "actividades_lista" => $actividades_list,
                        "actividades_listas" => $actividades_lista,
                    'actividades_por_mes' => $actividades_por_mes]);
    }
}
