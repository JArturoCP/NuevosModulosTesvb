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
        return view('investigacion.protocolos.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $name = $request->file('archivo_pdf')->getClientOriginalName();
 
        $path =basename( $request->file('archivo_pdf')->store('public/files'));
        //dd($name."<br>".$path);

        $datosProtocolos = $request->all();

        inv_protocolos::create($datosProtocolos);
        return redirect()->route(route:'protocolos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function show( inv_protocolos $protocolo)
    {
       
        return view('investigacion.protocolos.show',compact('protocolo'));

        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function edit(inv_protocolos $protocolo)
    {
        $protocolo=inv_protocolos::findOrfail($id_protocolo);

        return view('investigacion.protocolos.edit', compact('protocolo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,inv_protocolos $protocolo)
    {
        $protocolo->update($request->all());
        return back();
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
