<?php

namespace App\Http\Controllers\investigacion;

use App\Models\inv_actividades;
use App\Models\inv_protocolos;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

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
            'descripcion' => 'required',
            'monto_solicitado' => 'required',
            'f_inicial' => 'required|before_or_equal:f_final',
            'f_final' => 'required|after_or_equal:f_inicial',
        ]);
        $datosActividades = request()->except('_token');

        inv_actividades::insert($datosActividades);
         return redirect()->back();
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
    public function edit(inv_actividades $actividade)
    {
        $actividade=inv_actividades::findOrfail($id_actividad);

        return view('investigacion.actividades.edit', compact('actividade'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_actividades  $inv_actividades
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_actividad)
    {
        $datosActividades = request()->except(['_token','_method']);
        inv_actividades::where('id_actividad','=',$id_actividad)->update($datosActividades);

        $actividades=inv_actividades::all();
        return redirect()->back();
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
        return redirect()->back();
    }
}
