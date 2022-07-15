<?php

namespace App\Http\Controllers\investigacion;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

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

        $customMessages = [
            'titulo.required' => 'El campo es obligatorio.',
            'resumen.required' => 'El campo es obligatorio.',
            'f_inicio.required' => 'El campo es obligatorio.',
            'f_fin.required' => 'El campo es obligatorio.',
           
        ];

        request()->validate(InvLinea::$rules, $customMessages);
        $request->validate([
           

        ]);
        $datosProtocolos = request()->except(['_token','_method']);

        // $datosProtocolos["archivo_pdf"]=$path;


        $datosProtocolos = $request->all();

        $datosProtocolos["archivo_pdf"]=$path;

        InvProtocolo::create($datosProtocolos);
        return redirect()->route('investigacion-general-protocolo.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvProtocolo  $InvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function show( InvProtocolo $protocolo)
    {
        $actividades=InvActividad::join("InvProtocolo","InvProtocolo.id_protocolo","inv_actividades.id_protocolo")

            ->get();

        return view("investigacion.protocolo.show",compact("protocolo","actividades"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvProtocolo $inv_protocolos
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
     * @param  \App\Models\InvProtocolo $iInvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,InvProtocolo $protocolo)
    {
        $request->validate([
            'titulo' => 'required',
            'resumen' => 'required',
            'f_inicio' => 'required',
            'f_final' => 'required',
        ]);
        $protocolo->update($request->all());
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvProtocolo  $InvProtocolo
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvProtocolo $protocolo)
    {
        $protocolo->delete();
          return redirect('investigacion-general-protocolo.destroy');
    }
}
