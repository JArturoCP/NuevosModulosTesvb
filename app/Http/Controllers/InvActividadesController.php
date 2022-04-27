<?php

namespace App\Http\Controllers;

use App\Models\inv_actividades;
use Illuminate\Http\Request;

class InvActividadesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $actividades=inv_actividades::all();
        return view('investigacion.actividades.index',compact('actividades'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('investigacion.activdades.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datosActividades = request()->except('_token');

        inv_actividades::insert($datosActividades);
         return redirect()->route('actividades.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_actividades  $inv_actividades
     * @return \Illuminate\Http\Response
     */
    public function show(inv_actividades $inv_actividades)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_actividades  $inv_actividades
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_actividades $inv_actividades)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_actividades  $inv_actividades
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, inv_actividades $inv_actividades)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_actividades  $inv_actividades
     * @return \Illuminate\Http\Response
     */
    public function destroy(inv_actividades $actividade)
    {
        $actividade->delete();
        return redirect('actividades');
    }
}
