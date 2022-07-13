<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvEvidencia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvEvidenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $evidencias = InvEvidencia::all();
       return view('investigacion.evidencias.index',compact('evidencias')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('investigacion.evidencias.create');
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
        $datosEvidencia = request()->except('_token');

        InvEvidencia::insert($datosEvidencia);
        return redirect()->route('evidencias.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvEvidencia  $InvEvidencia
     * @return \Illuminate\Http\Response
     */
    public function show(InvEvidencia $evidencia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvEvidencia  $inv_evidencias
     * @return \Illuminate\Http\Response
     */
    public function edit(InvEvidencia $id_evidencia)
    {
        //
        $evidencia=InvEvidencia::findOrfail($id_evidencia);

        return view('investigacion.evidencias.edit', compact('evidencia'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvEvidencia $InvEvidencia
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_evidencia)
    {
        //
        $datosEvidencia = request()->except(['_token','_method']);
        InvEvidencia::where('id_evidencia','=',$id_evidencia)->update($datosEvidencia);

        $evidencias=InvEvidencia::all();
        return view('investigacion.evidencias.index',compact('evidencias'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvEvidencia  $InvEvidencia
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvEvidencia $evidencia)
    {
        //
        $evidencia->delete();
        return redirect('evidencias');
    }
}
