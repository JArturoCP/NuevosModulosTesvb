<?php

namespace App\Http\Controllers;

use App\Models\PlanProyectoPractica;
use App\Models\PlanUnidade;
use Illuminate\Http\Request;

class ProyectoPracticaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:ver-Proyecto_Practica|crear-Proyecto_Practica|editar-Proyecto_Practica|borrar-Proyecto_Practica',['only' => ['index']]);
        $this->middleware('permission:crear-Proyecto_Practica', ['only' => ['create','store']]);
        $this->middleware('permission:editar-Proyecto_Practica', ['only' => ['edit','update']]);
        $this->middleware('permission:borrar-Proyecto_Practica', ['only' => ['destroy']]);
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
        $proyectoPractica = PlanProyectoPractica::create([
            'id_unidad' => $request->id_unidad,
            'grupo' => $request->grupo,
            'ponderacion' => $request->ponderacion
        ]);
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
        //
    }
}
