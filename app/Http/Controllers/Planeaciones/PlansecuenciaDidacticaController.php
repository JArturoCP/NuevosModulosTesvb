<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\plan_sistema_evaluacion;
use App\Models\Planeaciones\PlanEstraSesion;
use App\Models\Planeaciones\PlanProdSesion;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanSubSesion;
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
        //dd($request->all());
        $id_unidad = $request->input('id_unidad');
        $id_encabezado= $request->id_encabezado;
        $ponderacion=$request->ponderacion;
        $factores = $request->factores;

//dd($id_encabezado);
        foreach ($factores as $factor)
        {
            $valor=$ponderacion[$factor];
            plan_sistema_evaluacion::firstOrCreate([
                'id_factor'=>$factor,
                'ponderacion'=>$valor,
                'id_unidad'=>$id_unidad,
                'id_encabezado'=>$id_encabezado,
            ]);


        }
        //Select s.id_factor, s.ponderacion from plan_sistema_evaluacion s,
        //gnral_factores f where s.id_factor = f.id_factor;
        //$sistema_eva= plan_sistema_evaluacion::getFactoresPonderacion($id_unidad,$grupo,$id_encabezado);
        //dd($sistema_eva);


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
        $sistema_eva = plan_sistema_evaluacion::where('id_sistema_evaluacion', $id)->delete();

        return redirect()->back();
    }
}
