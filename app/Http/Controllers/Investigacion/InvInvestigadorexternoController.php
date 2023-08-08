<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvInvestigadorexterno;
use App\Models\Investigacion\InvProyectoVinculacion;
use App\Models\investigacion\InvInstitucionesexternass;

use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class InvInvestigadorexternoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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

       // dd($request->all());

        request()->validate(InvInvestigadorexterno::$rules);

        $datosInvestigador = request()->except('_token');

        $institucion=$request->institucion;
        //dd($institucion);
        if($institucion==0){
                    $institucion=InvProyectoVinculacion::create([
                        "desc_institucion"=>$request->newInstitucion,
                        "terminos_convenio"=>$request->terminosConvenio,
                    ]);
                    $institucion=$institucion->id_proyectov;
        }
       // dd($in)
        InvInvestigadorexterno::create([
            "id_protocolo"=>$request->id_protocolo,
            "nombre"=>$request->nombre,
            "id_proyectov"=>$institucion
        ]);

        Toastr::success('Investigador guardado correctamente','Exito');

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
    public function destroy(InvInvestigadorexterno $investigacion_g_investigador_e)
    {
        $investigacion_g_investigador_e->delete();
        Toastr::success('Investigador eliminado correctamente','Exito');

        return redirect()->back();
    }
}
