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
        // Guardar datos para el eje "Ser"
        $factorSer = implode(', ', $request->input('factorSer'));
        $plan_sis_eva_ser = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $factorSer,
            'ponderacion'   => $request->ponderacionSer,
            'id_eje'        => '1'
        ]);

        // Guardar datos para el eje "Convivir"
        $factorConvivir = implode(', ', $request->input('factorConvivir'));
        $plan_sis_eva_convivir = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $factorConvivir,
            'ponderacion'   => $request->ponderacionConvivir,
            'id_eje'        => '2'
        ]);

        // Guardar datos para el eje "Saber"
        $factorSaber = implode(', ', $request->input('factorSaber'));
        $plan_sis_eva_saber = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $factorSaber,
            'ponderacion'   => $request->ponderacionSaber,
            'id_eje'        => '3'
        ]);

        // Guardar datos para el eje "Hacer"
        $factorHacer = implode(', ', $request->input('factorHacer'));
        $plan_sis_eva_hacer = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $factorHacer,
            'ponderacion'   => $request->ponderacionHacer,
            'id_eje'        => '4'
        ]);


        $proyectoPractica = PlanProyectoPractica::where('id_unidad', $request->id_unidad)->where('grupo', $request->grupo)->first();
        if ($proyectoPractica) {
            $proyectoPractica->ponderacion = $request->ponderacionHacer;
            $proyectoPractica->save();
        }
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
