<?php

namespace App\Http\Controllers;

use App\Models\Aspectos;
use Illuminate\Http\Request;

class AspectosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $aspecto=Aspectos::all();
        return view('investigacion.aspectos.index',compact('aspecto'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('investigacion.aspectos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datosAspectos = request()->except('_token');

         Aspectos::insert($datosAspectos);
         return redirect()->route('aspectos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function show(Aspectos $aspectos)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function edit(Aspectos $aspectos)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Aspectos $aspectos)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Aspectos  $aspectos
     * @return \Illuminate\Http\Response
     */
    public function destroy(Aspectos $aspecto)
    {
        $aspecto->delete();
          return redirect('aspectos');
    }
}
