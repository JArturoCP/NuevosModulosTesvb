<?php

namespace App\Http\Controllers\investigacion;

use App\Models\inv_resultados;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvResultadosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $resultados=inv_resultados::all();
        return view('investigacion.resultados.index',compact('resultados'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('investigacion.resultados.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datosResultados = request()->except('_token');

        inv_resultados::insert($datosResultados);
         return redirect()->route('resultados.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_resultados  $inv_resultados
     * @return \Illuminate\Http\Response
     */
    public function show(inv_resultados $inv_resultados)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_resultados  $inv_resultados
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_resultados $inv_resultados)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_resultados  $inv_resultados
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, inv_resultados $inv_resultados)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_resultados  $inv_resultados
     * @return \Illuminate\Http\Response
     */
    public function destroy(inv_resultados $resultado)
    {
        $resultado->delete();
          return redirect('resultados');
    }
}
