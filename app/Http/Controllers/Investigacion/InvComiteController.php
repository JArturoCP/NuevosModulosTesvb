<?php

namespace App\Http\Controllers\Investigacion;

use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvAsignaeva;
use App\Models\investigacion\InvAspecto;
use App\Models\investigacion\InvAspeval;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvDocumento;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvProtprod;
use App\Models\investigacion\InvResultado;
use App\Models\investigacion\InvValor;
use App\Models\investigacion\InvEvaluacion;
use Codedge\Fpdf\Fpdf\Fpdf;
use http\Env\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\investigacion\InvInvestigador;
use App\Models\general\GnralCarrera;
use App\Models\general\GnralPeriodo;
use App\Models\User;
use App\Models\general\GnralHorario;
use App\Models\general\GnralPersonal;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Validator;

class InvComiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Ver-Comite|crear-Comite|Editar-Comite|Borrar-Comite',['only' => ['index']]);
        $this->middleware('permission:Crear-Comite', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Comite', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Comite', ['only' => ['destroy']]);

        $this->middleware('permission:Ver-Evaluacion|crear-Evaluacion|Editar-Evaluacion|Borrar-Evaluacion',['only' => ['evaluacionProtocolo']]);
        $this->middleware('permission:Crear-Evaluacion', ['only' => ['evaluacionProtocolo']]);
        $this->middleware('permission:Editar-Evaluacion', ['only' => ['evaluacionProtocolo']]);
        $this->middleware('permission:Borrar-Evaluacion', ['only' => ['evaluacionProtocolo']]);
    }
    public function index()
    {

        $comite_investigacion = InvComite::where('vigencia_fin','>=', now())->get();

        $investigadores = User::join('gnral_personales','users.id','gnral_personales.tipo_usuario')
            ->join("inv_investigadores","inv_investigadores.id_usuario",'users.id')
            ->where('users.tipo_usuario',2)
            ->select('inv_investigadores.id_investigador as value',"gnral_personales.nombre as label")
            ->get();

        //Usuarios docentes

        $periodos = GnralPeriodo::where('fecha_inicio', '<>', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"))->get();

        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.comite.index',
                    ['breadcrumbs' => $breadcrumbs,
                    'periodos' => $periodos,
                    'comite_investigacion' => $comite_investigacion,
                    'investigadores' => $investigadores]);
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

       // dd($request->all());
        request()->validate(InvComite::$rules);

        $comite = InvComite::whereBetween('vigencia_inicio', [$request->vigencia_inicio, $request->vigencia_fin])->orWhereBetween('vigencia_fin',[$request->vigencia_inicio, $request->vigencia_fin])->get();
        //dd($investigador->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre);
        $ifExist = false;
        $inv = InvInvestigador::find($request->id_investigador);
        //dd($inv->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre);
        foreach($comite as $dato){
            if($inv->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre == $dato->investigador->user->informacionPersonal->horarioActual()->periodoCarrera->carrera->nombre){
                $ifExist = true;
                break;
            }
        }
        if($ifExist)
        {

            Toastr::warning('El registro no puede ser completado,ya que solo puede haber un miembro de comite por carrera en el periodo de vigencia');
        }
        else
        {
            InvComite::firstOrCreate([
                "vigencia_inicio"=>$request->vigencia_inicio,
                "vigencia_fin"=>$request->vigencia_fin,
                "id_investigador"=>$request->id_investigador,
            ]);
            Toastr::success('Registro guardado correctamente','Exito');
        }


        //InvAspeval::Create($request->all());
        //InvEvaluacion::Create($request->all());
        //$investigador->Create();
        //$investigador->save()doesntHave('asignacionEvaluacion');


        return redirect()->route('investigacion-jd-comite.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
    public function update(Request $request,InvComite $investigacion_jd_comite)
    {
        request()->validate(InvComite::$rules);

        $datoComite = request()->except(['_token','_method', 'id_investigador']);

        $investigacion_jd_comite->update($datoComite);

        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvComite $investigacion_jd_comite)
    {
        if($investigacion_jd_comite->asignacionEvaluacion->count() == 0)
        {
            //dd($investigacion_jd_comite);
            //dd($investigacion_jd_comite->asignacionEvaluacion->count());
            $investigacion_jd_comite->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-comite');

    }

    public function evaluacionProtocolo(){
        $comite_investigacion = InvComite::where('vigencia_fin','>=', now())->get();
        $protocolos= InvProtocolo::join("inv_evaluaciones","inv_evaluaciones.id_protocolo","inv_protocolos.id_protocolo")
            ->join("inv_comite","inv_comite.id_comite","inv_evaluaciones.id_comite")
            ->join("inv_investigadores","inv_investigadores.id_investigador","inv_comite.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id)
            ->where("inv_protocolos.estado",3)
            //->select("inv_evaluaciones.id_evaluacion")
            //->pluck("inv_evaluaciones.id_evaluacion");
            ->select("inv_protocolos.*")
            ->get();// condicion para mostrar protocolos
        $investigadores = InvComite::where('vigencia_fin','>=', now())->get();

        /*$ultimosDatos = InvProtocolo::whereHas('asignacionEvaluacion', function ($query) {
            $query->whereHas('evaluacion', function ($query) {
                $query->whereIn('id_resultado', [1, 2, 3, 4, 5]);
            });
        })->orderBy('created_at', 'desc')->take(10)->get();*/

      //  dd($protocolos);


        return view('investigacion.comite.evaluacion-protocolos',
            ['protocolos' => $protocolos,
                    'investigadores' => $investigadores,
                    /*'ultimosDatos'=>$ultimosDatos,*/
                    'comite_investigacion' => $comite_investigacion
            ]);
    }

    public function estructura(Request $request, InvProtocolo $investigacion_g_protocolo){
       // dd("hola");




        $evaluacion = InvEvaluacion::all();
        $resultados = InvResultado::all();
        $invEvaluacion=count(InvProtocolo::showResultados($investigacion_g_protocolo));
        //dd($invEvaluacion);

        //dd($resultados);
        $aspeval = InvAspeval::all();
        //$documento = InvDocumento::select('propietario_id');
        $aspectos = InvAspecto::all();
        $valor = InvValor::all();
        //dd($documento);
        return view('investigacion.comite.estructura',
            ['protocolo' => $investigacion_g_protocolo,
                'evaluacion' => $evaluacion,
                'resultados' => $resultados,
                'aspectos' => $aspectos,
                'aspeval'=> $aspeval,
                'valor' => $valor,
                'resEvaluacion'=>$invEvaluacion,
                //'documento' => $documento,
            ]);
    }
    public function resultadosestructura(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacione = InvEvaluacion::firstOrCreate([
            'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => 8,
            'comentario' => "",
            'fecha' => now()]);

        Toastr::success('Protocolo enviado correctamente', 'Exito');
        return redirect()->route('investigacion-g-protocolo.index');
    }
    public function protocoloReactivado(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacione = InvEvaluacion::firstOrCreate([
            'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => 9,
            'comentario' => "El Protocolo a Sido Reactivado Para Su Edicion",
            'fecha' => now()]);

        Toastr::success('Protocolo enviado correctamente', 'Exito');
        return redirect()->route('investigacion-g-protocolo.index');
    }

    public function convocatoriaTerminada(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacione = InvEvaluacion::firstOrCreate([
            'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => 3,
            'comentario' => "El protocolo se Rechazo por termino de convocatoria",
            'fecha' => now()]);
        Toastr::warning('La convocatoria termino el protocolo fue rechazado', 'Advertencia');
    }
    public function resultadostabla(Request $request, InvProtocolo $investigacion_g_protocolo){
        // dd("hola");
        //dd($investigacion_g_protocolo->id_protocolo);
        //protocolos->Asignaevaluaciones->evaluaciones->aspectoeval->valores
        $evaluacion = InvEvaluacion::all();
        $resultados = InvResultado::all();
        $aspeval = InvAspeval::all();
        //$documento = InvDocumento::select('propietario_id');
        $aspectos = InvAspecto::all();
        $valor = InvValor::all();
        //dd($documento);
        $show_resultados=InvProtocolo::showResultados();
        $show_resultados_e=InvProtocolo::showResultadoEvaluacion();

        return view('investigacion.comite.resultados-estructura',
            ['protocolo' => $investigacion_g_protocolo,
                'evaluacion' => $evaluacion,
                'resultados' => $resultados,
                'aspectos' => $aspectos,
                'aspeval'=> $aspeval,
                'valor' => $valor,
                'show_resultados'=>$show_resultados,
                'show_resultados_e'=>$show_resultados_e,
                //'documento' => $documento,
            ]);
    }


    public function evaluador(Request $request, InvProtocolo $investigacion_g_protocolo){
       // dd($request->all());

        $data = $request->validate([
            "aspecto"    => "required|array|min:16",
            //"comentario"    => "required|array|min:22",
            "comentarios" => "required",
            "resultado_final" => "required",
        ],[],[
            //'comentario' => 'Comentario',
            'comentarios' => 'Comentario final',
            'resultado_final' => 'Resultado evaluación',
        ]);

        $id_evaluacion=InvEvaluacion::find($request->campo_oculto);//campo oculto => id_evaliacion

        //dd($id_evaluacion);
        //dd($request->all());
        //Evaluacion Final
        $id_evaluacion->update([
            //'id_asignaeva' => $request->campo_oculto,
            'id_resultado' => $request->resultado_final,
            'comentario' => $request->comentarios,
            'fecha' => now()
        ]);
        $investigacion_g_protocolo->update([
            "estado"=>$request->resultado_final
        ]);
        foreach($request->aspecto as $key => $valore){
         //Aspectos a Evaluar del protocolo
        $Aspeval = InvAspeval::firstOrCreate([
            'id_aspecto' => $key,
            'id_valor' => $valore,
            'comentario' => $request->comentario[$key],
            'id_evaluacion' => $id_evaluacion->id_evaluacion,
            ]);
        }
        return redirect()->route('investigacion-r-evaluacionprot.evaluacionProtocolo');
        //return view('investigacion.comite.evaluacion-protocolos');

    }
    public function cronograma(InvProtocolo $investigacion_g_protocolo)
    {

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
                ->select("f_inicial",'descripcion','monto_solicitado')
                ->selectRaw("month(f_inicial) as mes")
                ->get();

            $productos=InvProtProd::join("inv_productose","inv_protprod.id_productoe","inv_productose.id_productose")
                ->whereYear("inv_protprod.fecha",$i)
                ->where("id_protocolo",$investigacion_g_protocolo->id_protocolo)
                ->orderBy('fecha')->select('descripcion_pe')->selectRaw("month(fecha) as mes")->get();
            $datos->push(["year"=>$i,"actividades"=>$actividades,"productos"=>$productos]);
        }
        $count_act = 0;
        foreach ($actividades_por_mes as $mes)
            if($mes['numero_actividades']>0)
                $count_act++;

        //Titulo
        $pdf = new Fpdf('P','mm','A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 7.5);
        $pdf->Image('images/3.png',20,8,170);
        $pdf->Ln(15);
        $pdf->Cell(0, 5, utf8_decode('CRONOGRAMA DE ACTIVIDADES PARA PROYECTO DE INVESTIGACIÓN DEL TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO'),0,11,'C');

        //Info
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->Cell(0, 5,utf8_decode("Nombre del Proyecto: ".$investigacion_g_protocolo->titulo), 0, 11);
        $pdf->Cell(0, 5, utf8_decode("Docente: ".auth()->user()->name), 0, 11);
        $pdf->Cell(0, 5,"Fecha de inicio: ". $investigacion_g_protocolo->f_inicio->format('d-m-Y'),0,11);
        $pdf->Cell(0, 5,utf8_decode("Fecha de término: "). $investigacion_g_protocolo->f_fin->format('d-m-Y'), 0, 11);
        $pdf->Cell(0, 5,$count_act==0 ? 'Sin actividades':($count_act==(count($actividades_por_mes))?'Actividades Completas':'Actividades Faltantes'), 0, 11);

        //Cronograma

        $pdf->SetFont('Arial', 'B', 7.5);
        foreach ($datos as $dat) {

            $pdf->Cell(0, 5, utf8_decode("AÑO: ".$dat['year']), 0, 11, 'C');

            $pdf->Ln(5);
            $pdf->Cell(0, 5,utf8_decode("Sección I. Programa de actividades, calendarización y presupuesto solicitado"), 1, 0,'C',0);

            $pdf->Ln(5);
            $pdf->cell(8,5,"N.P.",1,0,0);
            $pdf->cell(40,5,utf8_decode("Actividades"),1,0,0);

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

            $i=1;
            foreach ($dat['actividades'] as $actividad)
            {
                $pdf->Ln(5);

                $pdf->setX($pdf->getX()+8);
                $setY=$pdf->getY();
                $pdf->multiCell(40,5,utf8_decode($actividad->descripcion),1,0,0);
                $setY=$pdf->getY()-$setY;

                $pdf->setXY(10,$pdf->getY()-$setY);
                $pdf->cell(8,$setY,$i,1,0,0);
                $pdf->setX(58);

                for($i=1;$i<=12;$i++)
                {
                    $pdf->Cell(9, $setY, ($i==$actividad->mes?'X':''), 1, 0, 0);
                }
                $pdf->Cell(34, $setY, $actividad->monto_solicitado, 1, 0, 'C');
                $pdf->setY($pdf->getY()+$setY-5);
                $i++;
            }

            $pdf->Ln(20);
            //productos Esperados
            $pdf->Cell(156, 5,utf8_decode("Sección II. Productos de la Investigación"), 1, 0,'C',0);
            $pdf->Ln(5);

            $pdf->cell(8,5,"N.P.",1,0,0);
            $pdf->cell(40,5,utf8_decode("Productos de la investigación"),1,0,0);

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

            $i=1;
            foreach ($dat['productos'] as $producto)
            {
                $pdf->Ln(5);


                $pdf->setX($pdf->getX()+8);
                $setY=$pdf->getY();
                $pdf->multiCell(40,5,utf8_decode($producto->descripcion_pe),1,0,0);
                $setY=$pdf->getY()-$setY;

                $pdf->setXY(10,$pdf->getY()-$setY);
                $pdf->cell(8,$setY,$i,1,0,0);
                $pdf->setX(58);
                for($i=1;$i<=12;$i++)
                {
                    $pdf->Cell(9, $setY, ($i==$producto->mes?'X':''), 1, 0, 0);
                }
                $pdf->setY($pdf->getY()+$setY-5);
                $i++;
            }

            $pdf->Ln(20);

        }
// Posición: a 1,5 cm del final

        // Arial italic 8
        $pdf->SetFont('Arial', 'B', 8);
        // Número de página
        $pdf->Cell(320,10,'FO-TESVB-114 V.0 04/11/2021 ',0,0,'C');
        $pdf->Output();
        exit;


    }


}

