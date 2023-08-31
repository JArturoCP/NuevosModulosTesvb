<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvProyectoVinculacion;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;

class InvResumenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $protocolos = InvProtocolo::all();
        //dd($protocolos);

        $protocolosAceptados = InvProtocolo::where('inv_protocolos.estado', 5)
            ->where("f_fin",">=", now())
            ->get(['inv_protocolos.*']);


        $protocolosRechazados = InvProtocolo::where('inv_protocolos.estado', 6)
            ->where("f_fin",">=", now())
            ->get(['inv_protocolos.*']);


        $protocolosAceptadosconCambios = InvProtocolo::where('inv_protocolos.estado', 7)
            ->where("f_fin",">=", now())
            ->get(['inv_protocolos.*']);
        //dd($protocolosAceptados);

        $instituciones=InvProyectoVinculacion::whereNotNull("convenio")->get();

        return view("investigacion.resumen.index",
            [   'protocolos' => $protocolos,
                'instituciones'=>$instituciones,
                'protocolosAceptados'=>$protocolosAceptados,
                'protocolosRechazados'=>$protocolosRechazados,
                'protocolosAceptadosconCambios'=>$protocolosAceptadosconCambios]);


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
    public function update(Request $request, InvProtocolo $resumen_protocolo)
    {
        $resumen_protocolo->update(["estado"=>8]);
        //dd($resumen_protocolo);

        Toastr::success('Protocolo devuelto','Exito');
        return redirect()->back();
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
