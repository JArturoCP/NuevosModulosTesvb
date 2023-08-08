<?php

<<<<<<<< HEAD:app/Http/Controllers/EstrategiasController.php
namespace App\Http\Controllers;

========
namespace App\Http\Controllers\investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvInstitucionesexternass;
>>>>>>>> origin/dev-investigacion:app/Http/Controllers/investigacion/InvInstitucionesexternas.php
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

<<<<<<<< HEAD:app/Http/Controllers/EstrategiasController.php
class EstrategiasController extends Controller
========
class InvInstitucionesexternas extends Controller
>>>>>>>> origin/dev-investigacion:app/Http/Controllers/investigacion/InvInstitucionesexternas.php
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('permission:Ver-Estrategias|Crear-Estrategias|Editar-Estrategias|Borrar-Estrategias',['only' => ['index']]);
        $this->middleware('permission:Crear-Estrategias', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Estrategias', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Estrategias', ['only' => ['destroy']]);
    }
    public function index()
    {   
        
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
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvInvestigadorexterno $investigacion_g_investigador_e)
    {
        
    }
}