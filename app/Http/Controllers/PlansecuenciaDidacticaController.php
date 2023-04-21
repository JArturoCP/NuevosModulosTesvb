<?php

namespace App\Http\Controllers;

use App\Models\PlanEstraSesion;
use App\Models\PlanProdSesion;
use App\Models\PlanProyectoPractica;
use App\Models\PlanSecuenciaDidactica;
use App\Models\PlanSubSesion;
use App\Models\plan_sistema_evaluacion;
use DB;
use Illuminate\Http\Request;

class PlansecuenciaDidacticaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:ver-Plan_Secuencia_Didactica|crear-Plan_Secuencia_Didactica|editar-Plan_Secuencia_Didactica|borrar-Plan_Secuencia_Didactica',['only' => ['index']]);
        $this->middleware('permission:crear-Plan_Secuencia_Didactica', ['only' => ['create','store']]);
        $this->middleware('permission:editar-Plan_Secuencia_Didactica', ['only' => ['edit','update']]);
        $this->middleware('permission:borrar-Plan_Secuencia_Didactica', ['only' => ['destroy']]);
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
        $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'factor'        => $request->factorSer,
            'ponderacion'   => $request->ponderacionSer,
            'eje'           =>'1'
        ]);
        $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'factor'        =>$request->factorConocer,
            'ponderacion'   =>$request->ponderacionConocer,
            'eje'           =>'2'
        ]);
         $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'factor'        =>$request->factorHacer,
            'ponderacion'   =>$request->ponderacionHacer,
            'eje'           =>'3'
        ]);
          $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'factor'        =>$request->factorConvivir,
            'ponderacion'   =>$request->ponderacionConvivir,
            'eje'           =>'4'
        ]);
        $proyectoPractica = PlanProyectoPractica::where('id_unidad' , $request->id_unidad,)->where('grupo',  $request->grupo)->update(['ponderacion' => $request->ponderacionHacer ]);
         return redirect()->back();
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
        $secuencia = PlanSecuenciaDidactica::find($id)->delete();
        $prodSes = PlanProdSesion::where('id_secuencia', $id)->delete();
        $estraSes = PlanEstraSesion::where('id_secuencia', $id)->delete();
        $subSes = PlanSubSesion::where('id_secuencia', $id)->delete();
        //return compact(['prodSes', 'estraSes', 'subSes']);
        return redirect()->back();
    }
}
