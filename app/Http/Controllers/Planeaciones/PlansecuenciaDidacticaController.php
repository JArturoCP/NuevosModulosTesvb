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
        $id_unidad = $request->input('id_unidad');
        $id_encabezado = $request->input('id_encabezado');
        $ponderaciones = $request->input('ponderacion', []);
        $factores = $request->input('factores', []);

        plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        foreach ($factores as $factor) {
            $valor = $ponderaciones[$factor] ?? 0;
            plan_sistema_evaluacion::create([
                'id_factor' => $factor,
                'ponderacion' => $valor,
                'id_unidad' => $id_unidad,
                'id_encabezado' => $id_encabezado,
            ]);
        }
        return redirect()->back()->with('success', 'Datos actualizados correctamente.');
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
    public function edit($id_unidad, $grupo, $id_encabezado)
    {
        $ejes = Ejes::with('factores')->get();
        $sistema_eva = plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->get();

        $ponderaciones = [];
        foreach ($sistema_eva as $item) {
            $ponderaciones[$item->id_factor] = $item->ponderacion;
        }
        return view('planeaciones.vista_docente.modal_sistema_evaluacion', compact('ejes', 'ponderaciones', 'id_unidad', 'grupo', 'id_encabezado'));
    }




    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_encabezado)
    {
        $id_unidad = $request->input('id_unidad');
        $factores = $request->input('factores', []);
        $ponderaciones = $request->input('ponderacion', []);

        plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        // Insertar los nuevos factores y ponderaciones
        foreach ($factores as $factor) {
            $valor = $ponderaciones[$factor];
            plan_sistema_evaluacion::create([
                'id_factor' => $factor,
                'ponderacion' => $valor,
                'id_unidad' => $id_unidad,
                'id_encabezado' => $id_encabezado,
            ]);
        }

        return redirect()->back()->with('success', 'Datos actualizados correctamente.');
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
