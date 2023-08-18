<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvProtocolo;

class InvHorasPropuestasController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Ver-Horas_Propuestas|Crear-Horas_Propuestas|Editar-Horas_Propuestas|Borrar-Horas_Propuestas',['only' => ['index']]);
        $this->middleware('permission:Crear-Horas_Propuestas', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Horas_Propuestas', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Horas_Propuestas', ['only' => ['destroy']]);
    }
    public function index()
    {
        $investigadores=InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id)
            ->select("users.*")
            ->get();

        $proyectos= InvProtocolo::join("inv_investigadores","inv_investigadores.id_investigador","inv_protocolos.id_investigador")
            ->join("users","inv_investigadores.id_usuario","users.id")
            ->where("users.id",auth()->user()->id)
            ->select("inv_protocolos.*")
            ->get();

        return view('investigacion.horas_propuestas.index',
            [   'investigadores' => $investigadores,
                'proyectos'=> $proyectos,
        ],compact("investigadores",));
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

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvInstitucion $investigacion_g_institucions)
    {

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvInstitucion $investigacion_g_institucions)
    {

    }
}
