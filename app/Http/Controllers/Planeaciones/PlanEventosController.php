<?php

namespace App\Http\Controllers\Planeaciones;

use App\Http\Controllers\Controller;
use App\Models\Planeaciones\PlanEventos;
use Illuminate\Http\Request;

class PlanEventosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
{
    $eventos = PlanEventos::all();
    return view('planeaciones.plan-eventos-sesion.index', compact('eventos'));
}


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('planeaciones.plan-eventos-sesion.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
        public function store(Request $request)
    {
        $validated = $request->validate([
            'descripcion' => 'required|string|max:600',
        ]);

        PlanEventos::create($validated);

        return redirect()->route('plan-eventos-sesion.index')->with('success', 'Evento creado exitosamente.');
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Planeaciones\PlanEventos  $planEventos
     * @return \Illuminate\Http\Response
     */
    public function show(PlanEventos $planEventos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Planeaciones\PlanEventos  $planEventos
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $evento = PlanEventos::findOrFail($id);
        return view('planeaciones.plan-eventos-sesion.edit', compact('evento'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Planeaciones\PlanEventos  $planEventos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'descripcion' => 'required|string|max:600',
        ]);

        $evento = PlanEventos::findOrFail($id);
        $evento->update($validated);

        return redirect()->route('plan-eventos-sesion.index')->with('success', 'Evento actualizado exitosamente.');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Planeaciones\PlanEventos  $planEventos
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        PlanEventos::findOrFail($id)->delete();

        return redirect()->route('plan-eventos-sesion.index')->with('success', 'Evento eliminado exitosamente.');
    }

}
