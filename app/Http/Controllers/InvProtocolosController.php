<?php

namespace App\Http\Controllers;

use App\Models\inv_protocolos;
use Illuminate\Http\Request;

class InvProtocolosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $protocolos=inv_protocolos::all();
        return view('investigacion.protocolos.index',compact('protocolos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('investigacion.protocolos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $datosProtocolos = request()->except('_token');

        inv_protocolos::insert($datosProtocolos);
         return redirect()->route('protocolos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function show(inv_protocolos $inv_protocolos)
    {
        return view('investigacion.protocolos.show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_protocolos $inv_protocolos)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, inv_protocolos $inv_protocolos)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function destroy(inv_protocolos $protocolo)
    {
        $protocolo->delete();
          return redirect('protocolos');
    }
}
