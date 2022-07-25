<?php

namespace App\Http\Controllers\investigacion;

use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvEvidencia;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvLinea;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvAsignaeva;
use App\Models\investigacion\InvRol;
use App\Models\investigacion\InvAspecto;
use App\Models\investigacion\InvAspeVal;
use App\Models\general\User;




use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InvActividadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $actividad = InvActividad::first();//
        $protocolo = InvProtocolo::first();
        $evidencia = InvEvidencia::first();
        $productose = InvProductose::first();
        $linea = InvLinea::first();
        $investigador = InvInvestigador::first();
        $asigna_eva = InvAsignaeva::first();
        $usuario = User::first();
        $rol = InvRol::first();
        $aspecto = InvAspecto::first();
        $aspectoval = InvAspeval::first();






        // dd(
        //     $aspectoval->aspecto,
        //     $aspectoval->valor,
        //     $protocolo->linea,
        //     $protocolo->convocatoria,
        //     $protocolo->convocatoria->protocolos,
        //     $protocolo->linea->carrera,
        //     $protocolo->linea->carrera->lineas,
        //     $rol->investigadores,
        //     $usuario,
        //     $usuario->investigador,
        //     $usuario->investigador->periodo->investigadores,
        //     $usuario->informacionPersonal,
        //     $actividad->protocolo, 
        //     $protocolo->actividades,
        //     $protocolo->productosEsperados, 
        //     $evidencia->productose, 
        //     $productose->evidencias,
        //     $productose->protocolos,
        //     $protocolo->linea,
        //     $linea->protocolos,
        //     $protocolo->investigadores,
        //     $protocolo->investigador->rol,
        //     $protocolo->investigador,
        //     $protocolo->investigador->asignacionEvaluacionProtocolos,
        //     $asigna_eva->investigador,
        //     $asigna_eva->protocolo,
        //     $asigna_eva,
            

        // );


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
        $request->validate([
            'descripcion' => 'required',
            'monto_solicitado' => 'required',
            'f_inicial' => 'required|before_or_equal:f_final',
            'f_final' => 'required|after_or_equal:f_inicial',
        ]);
        $datosActividades = request()->except('_token');

        InvActividad::insert($datosActividades);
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
    public function update(Request $request, $id_actividad)
    {
        $datosActividades = request()->except(['_token','_method']);
        InvActividad::where('id_actividad','=',$id_actividad)->update($datosActividades);

        $actividades=InvActividad::all();
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InvActividad  $InvActividad
     * @return \Illuminate\Http\Response
     */
    public function destroy(InvActividad $actividade)
    {
        $actividade->delete();
        return redirect()->back();
    }

    public function actividades(InvProtocolo $investigacion_g_protocolo){
        $breadcrumbs = [

            ['name' => $investigacion_g_protocolo->titulo],
        ];
        return view('investigacion.actividades.actividades-protocolo',['breadcrumbs' => $breadcrumbs, 'actividades' => $investigacion_g_protocolo->actividades]);


    }
}
