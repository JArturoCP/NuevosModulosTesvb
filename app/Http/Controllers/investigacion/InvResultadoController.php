<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvResultado;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvResultadoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $resultados = InvResultado::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.resultados.index',['breadcrumbs' => $breadcrumbs, 'resultados' => $resultados]);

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

        InvResultado::insert($datosResultados);
        return redirect()->route('investigacion-resultado.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function show(InvResultado $investigacion_resultado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function edit(InvResultado $investigacion_resultado)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvResultado $investigacion_resultado)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvResultado  $InvResultado
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvResultado $investigacion_resultado)
    {
        dd($investigacion_resultado->evaluaciones);
        if($investigacion_resultado->whereHas('evaluaciones')){
            dd("w");
        }
        $investigacion_resultado->delete();
        
        return redirect('investigacion-resultado');
    }
}
