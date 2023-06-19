<?php

namespace App\Http\Controllers;

use App\Models\PlanProyectoPractica;
use App\Models\PlanUnidade;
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
    public function create(Request $request)
    {
        $unidad = PlanUnidade::findOrFail($request->unidad);
        return redirect()->back()->with(['proyectoPractica'=>true, 'unidad'=>$unidad, 'grupo'=>$request->grupo]);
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
            'grupo' => 'required',
            'ponderacion' => 'required',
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
    public function update(Request $request, PlanProyectoPractica $planProyectoPractica)
    {
        $request->validate([
            'id_unidad' => 'required',
            'grupo' => 'required',
            'ponderacion' => 'required',
        ]);

        $planProyectoPractica->update($request->all());
        return redirect()->back();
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
