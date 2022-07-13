<?php

namespace App\Http\Controllers\investigacion;
<<<<<<<< HEAD:app/Http/Controllers/investigacion/InvProtocolosController.php

use App\Models\inv_protocolos;
use App\Models\inv_lineas;
use App\Models\inv_actividades;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvProtocolosController extends Controller
========
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class InvProtocoloController extends Controller
>>>>>>>> correcciones-codigo:app/Http/Controllers/investigacion/InvProtocoloController.php
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    
    {

        $datosLineas=InvLinea::all();
        //$datosLineas=inv_lineas::join("inv_protocolos","inv_lineas.id_linea","=","inv_protocolos.id_linea")
          //  ->select("inv_lineas.descripcion_l")
            //->get();
        $protocolos=InvProtocolo::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
            
        ];
        return view('investigacion\protocolos\index',['breadcrumbs' => $breadcrumbs, 'protocolos' => $protocolos,'datosLineas'=>$datosLineas]);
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
        //dd($request);
        $request->validate([
            'titulo' => 'required',
            'resumen' => 'required',
            'f_inicio' => 'required|before_or_equal:f_final',
            'f_final' => 'required|after_or_equal:f_inicio',
            'archivo_pdf' => 'required','max:5120',

        ]);
        $name = $request->file('archivo_pdf')->getClientOriginalName();

        $path =basename( $request->file('archivo_pdf')->store('public/files'));


        $datosProtocolos = $request->all();

        $datosProtocolos["archivo_pdf"]=$path;

        InvProtocolo::create($datosProtocolos);
        return redirect()->route('protocolos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function show( InvProtocolo $protocolo)
    {

        $actividades=InvActividad::join("inv_protocolos","inv_protocolos.id_protocolo","inv_actividades.id_protocolo")

            ->get();

        return view("investigacion.protocolos.show",compact("protocolo","actividades"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function edit(InvProtocolo $protocolo)
    {


        return view('investigacion.protocolos.edit', compact('protocolo'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,InvProtocolo $protocolo)
    {
        $request->validate([
            'titulo' => 'required',
            'resumen' => 'required',
            'f_inicio' => 'required',
            'f_final' => 'required',
            'archivo_pdf' => 'required','max:5120',

        ]);
        $protocolo->update($request->all());
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inv_protocolos  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtocolo $protocolo)
    {
        $protocolo->delete();
          return redirect('protocolos');
    }
}
