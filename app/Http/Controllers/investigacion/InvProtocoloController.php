<?php

namespace App\Http\Controllers\investigacion;
use App\Http\Controllers\Controller;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvActividades;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use CreateInvLineasTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class InvProtocoloController extends Controller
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
        $Usuarios=User::join("inv_protocolo","inv_protocolo.id_investigador","=","users.id")
            ->get();

        $protocolos=InvProtocolo::all();

        return view('investigacion.protocolo.index',compact('protocolos',"datosLineas"));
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
            'f_inicio' => 'required|before_or_equal:f_fin',
            'f_fin' => 'required|after_or_equal:f_inicio',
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
     * @param  \App\Models\InvProtocolo $InvProtocol
     * @return \Illuminate\Http\Response
     */
    public function show( InvProtocolo $protocolo)
    {

        $actividades=inv_actividades::join("InvProtocol","inv_protocolos.id_protocolo","inv_actividades.id_protocolo")

            ->get();

        return view("investigacion.protocolos.show",compact("protocolo","actividades"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvProtocol  $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function edit(InvProtocolo$protocolo)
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
            'f_fin' => 'required',
            'archivo_pdf' => 'required','max:5120',

        ]);
        $protocolo->update($request->all());
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProtocol $inv_protocolos
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtocol $protocolo)
    {
        $protocolo->delete();
          return redirect('protocolos');
    }
}
