<?php

namespace App\Http\Controllers\investigacion;
use App\Http\Controllers\Controller;

use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvAsignaeva;
use App\Models\investigacion\InvInvestigador;
use Brian2694\Toastr\Facades\Toastr;

use Illuminate\Http\Request;

class InvAsignacionProtocoloController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * Función que retorna vista principal para
     * que el jefe de comite asigne qué miembro
     * del comite evaluará un protocolo determinado
     * Se muestran solo aquellos protocolos que no
     * tengan asignado un evaluador.
     */
    public function index()
    {
        $protocolos = InvProtocolo::doesntHave('asignacionEvaluacion')->get();
        $investigadores = InvInvestigador::where('id_rol', 2)->get();

        // dd($protocolos);

        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.asignacion-protocolos.index',
                    ['breadcrumbs' => $breadcrumbs, 
                    'protocolos' => $protocolos,
                    'investigadores' => $investigadores
                ]);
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
     * Función que garda los cambios en la tabla
     * inv_asignaeva para indicar los protocolos
     * que evalua un investigador miembro del comité
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_investigador' => 'required'
        ]); 

        InvAsignaeva::create([
            'propietario_id' => $request->id_protocolo,
            'propietario_type' => 'App\Models\investigacion\InvProtocolo',
            'id_investigador' => $request->id_investigador
        ]);
        
        Toastr::success('El protocolo ha sido asignado correctamente','Exito');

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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
