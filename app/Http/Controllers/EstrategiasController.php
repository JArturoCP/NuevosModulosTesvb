<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EstrategiasController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Ver-Planeacion-Estrategias|Crear-Planeacion-Estrategias|Editar-Planeacion-Estrategias|Borrar-Planeacion-Estrategias',['only' => ['index']]);
        $this->middleware('permission:Crear-Planeacion-Estrategias', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Planeacion-Estrategias', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Planeacion-Estrategias', ['only' => ['destroy']]);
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
        $Estrategia = new PlanProducto();
        return view('plan-producto.create', compact('planProducto'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
