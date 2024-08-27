<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\PlanProyectoPractica;
use App\Models\Planeaciones\PlanUnidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProyectoPracticaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $planProyectoPracticas = PlanProyectoPractica::all();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    /*public function create(Request $request)
    {
        $unidad = PlanUnidade::findOrFail($request->unidad);
        return redirect()->back()->with(['proyectoPractica'=>true, 'unidad'=>$unidad, 'grupo'=>$request->grupo]);
    }*/

    public function create(Request $request)
    {
        $unidad = PlanUnidade::findOrFail($request->unidad);
        return redirect()->back()->with(['proyectoPractica' => true, 'unidad' => $unidad, 'grupo' => $request->grupo]);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_unidad' => 'required',
            'Descripcion_p' => 'required',
            'grupo' => 'required',
        ]);

        PlanProyectoPractica::create($request->all());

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
    public function edits($id)
    {
        $plan = PlanProyectoPractica::findOrFail($id);

        return view('', compact('plan'));
    }

    public function edit($id)
    {
        $plan = PlanProyectoPractica::findOrFail($id);
        //dd($plan);
        return view('planeaciones.vista_docente.editproyectopractica', compact('plan'));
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
        $request->validate([
            'id_unidad' => 'required|integer',
            'grupo' => 'required|integer',
            'Descripcion_p' => 'nullable|string',
        ]);

        $plan = PlanProyectoPractica::findOrFail($id);
        $plan->update($request->all());

        return redirect()->back()->with('success', 'Registro actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $planProyectoPractica = DB::table('plan_proyecto_practicas')->where('id_plan_proyecto_practica', $id)->delete();

        return redirect()->back();
    }


}
