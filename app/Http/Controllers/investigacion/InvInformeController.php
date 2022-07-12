<?php

namespace App\Http\Controllers\investigacion;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\investigacion\InvInforme;


class InvInformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $informes = InvInforme::orderBy('fecha_inicio','ASC')->get();
        return view('investigacion.informes.index', compact('informes'));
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
        // dd($request->validar);

        $request->validate([
            'fecha_inicio' => 'required',
            'fecha_fin' => ['required', 'after:fecha_inicio'],
            'descripcion' => 'required'
        ]);

        InvInforme::create([
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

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
        $request->validate([
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'descripcion' => 'required'
        ]);
        
        InvInforme::where('id_informe',$request->id_informe)->update([
            'fecha_fin' => $request->fecha_fin,
            'fecha_inicio' => $request->fecha_inicio,
            'descripcion' => $request->descripcion
        ]);
        
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $informe = InvInforme::find($id);
        $informe->delete();
        return redirect()->back();
    }
}
