<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\inv_valores;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvValoresController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $valor=inv_valores::all();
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

         inv_valores::insert($datosValores);
         return redirect()->route('valores.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_valores  $inv_valores
     * @return \Illuminate\Http\Response
     */
    public function show(inv_valores $valore)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_valores  $inv_valores
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_valores $valore)
    {
        $valore=inv_valores::findOrfail($id_valor);

        return view('investigacion.valores.edit', compact('valore'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_valores  $inv_valores
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_valor)
    {
        $datosValores = request()->except(['_token','_method']);
        inv_valores::where('id_valor','=',$id_valor)->update($datosValores);

        $valor=inv_valores::all();
        return view('investigacion.valores.index',compact('valor'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_valores  $inv_valores
     * @return \Illuminate\Http\Response
     */
    public function destroy(inv_valores $valore)
    {
          $valore->delete();
          return redirect('valores');
    }
}
