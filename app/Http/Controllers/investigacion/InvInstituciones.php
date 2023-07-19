<?php

namespace App\Http\Controllers\investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvInstitucionesexternass;
use App\Models\investigacion\InvInstitucion;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class InvInstituciones extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $instituciones = InvInstitucion::all();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.instituciones.index',['breadcrumbs' => $breadcrumbs, 'instituciones' => $instituciones]);
    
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
        request()->validate(InvInstitucion::$rules);


        $datosInstitucion = request()->except('_token', 'mode');

        InvInstitucion::insert($datosInstitucion);

        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-jd-instituciones.index');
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
        request()->validate(InvInstituciones::$rules);
        
        $datosInst = request()->except(['_token','_method']);

        $institucion_jd_inst->update($datosInst);
        Toastr::success('Registro editado correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvInstituciones $investigacion_g_investigador_e)
    {
        if($institucion_jd_inst->aspectosInst->count() == '0')
        {
            $institucion_jd_inst->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-valor');
    }
}