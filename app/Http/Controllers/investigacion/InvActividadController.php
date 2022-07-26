<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvInforme;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;


class InvActividadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $actividades = InvActividad::all();
        $protocolos = InvProtocolo::all();

        return view('investigacion.actividades.index',compact('actividades'));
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
        
        request()->validate(InvActividad::$rules);
        $datosActividades = request()->except('_token','mode');

        $informe = InvInforme::where('fecha_inicio' ,'<=', $request->f_inicial)->where('fecha_fin', '>=', $request->f_final)->first();

        if($informe == null)
            Toastr::warning('La actividad no puede ser registrada, ya que no se encuentran fechas de informes trimestrales válidas.');
        else
            InvActividad::create($datosActividades + ['id_informe' => $informe->id_informe]);

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function show(InvActividad $InvActividad)
    {
        //

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function edit(InvActividad $actividade)
    {
        $actividade=InvActividad::findOrfail($id_actividad);

        return view('investigacion.actividades.edit', compact('actividade'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InvActividad $investigacion_g_actividad)
    {
        request()->validate(InvActividad::$rules);
        
        $datosActividad = request()->except(['_token','id_actividad']);

        $investigacion_g_actividad->update($datosActividad);
        Toastr::success('Actividad editada correctamente','Exito');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvActividad $investigacion_g_actividad)
    {
        if($investigacion_g_actividad->informeProtocolo() == null ){
            $investigacion_g_actividad->delete();
            Toastr::success('Actividad eliminada correctamente','Exito');
        }
        else
            Toastr::warning('La actividad no puede ser eliminado, ya que se encuentran registrada en un reporte.');

        return redirect()->back();
    }

    public function actividades(InvProtocolo $investigacion_g_protocolo){
        $breadcrumbs = [
            ['link' => 'investigacion-g-protocolo', 'name' => 'Protocolos'],
            ['name' => $investigacion_g_protocolo->titulo],
        ];
        return view('investigacion.actividades.actividades-protocolo',['protocolo' => $investigacion_g_protocolo,'breadcrumbs' => $breadcrumbs, 'actividades' => $investigacion_g_protocolo->actividades]);


    }
}
