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
        $factorSer = is_array($request->input('factorSer')) ? implode(', ', $request->input('factorSer')) : '';
        $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $request->id_factor,
            'ponderacion'   => $request->ponderacionSer,
            'id_eje'        => $request->id_eje
        ]);

        $factorConvivir = is_array($request->input('factorConvivir')) ? implode(', ', $request->input('factorConvivir')) : '';
        $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $request->id_factor,
            'ponderacion'   => $request->ponderacionConvivir,
            'id_eje'        =>$request->id_eje

        ]);

        $factorSaber = is_array($request->input('factorSaber')) ? implode(', ', $request->input('factorSaber')) : '';
        $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $request->id_factor,
            'ponderacion'   => $request->ponderacionSaber,
            'id_eje'        =>$request->id_eje

        ]);

        $factorHacer = is_array($request->input('factorHacer')) ? implode(', ', $request->input('factorHacer')) : '';
        $plan_sis_eva = plan_sistema_evaluacion::create([
            'id_unidad'     => $request->id_unidad,
            'grupo'         => $request->grupo,
            'id_factor'     => $request->id_factor,
            'ponderacion'   => $request->ponderacionHacer,
            'id_eje'        =>$request->id_eje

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
