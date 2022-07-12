<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvValor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvValorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $valor=InvValor::all();
        return view('investigacion.valores.index',compact('valor'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('investigacion.valores.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $datosValores = request()->except('_token');

         InvValor::insert($datosValores);
         return redirect()->route('investigacion_valor.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function show(InvValor $investigacion_valor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function edit(InvValor $investigacion_valor)
    {
        $investigacion_valor=InvValor::findOrfail($id_valor);

        return view('investigacion.valores.edit', compact('investigacion_valor'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_valor)
    {
        $datosValores = request()->except(['_token','_method']);
        InvValor::where('id_valor','=',$id_valor)->update($datosValores);

        $valor=InvValor::all();
        return view('investigacion.valores.index',compact('valor'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvValor  $InvValor
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvValor $investigacion_valor)
    {
          $investigacion_valor->delete();
          return redirect('investigacion-valor');
    }
}
