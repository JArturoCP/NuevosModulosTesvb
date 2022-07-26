<?php

namespace App\Http\Controllers\investigacion;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\investigacion\InvInvestigador;
use App\Models\general\GnralCarrera;
use App\Models\general\GnralPeriodo;
use App\Models\User;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class InvComiteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $comite_investigacion = InvInvestigador::where('id_rol','2')->get();
        $investigadores = InvInvestigador::where('id_rol','3')->whereHas('user.informacionPersonal')->get();
        $periodos = GnralPeriodo::orderBy('fecha_inicio', 'DESC')->get();
        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];
        return view('investigacion.comite.index',
                    ['breadcrumbs' => $breadcrumbs, 
                    'periodos' => $periodos, 
                    'comite_investigacion' => $comite_investigacion, 
                    'investigadores' => $investigadores]);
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
        request()->validate(InvInvestigador::$rules);

        $investigador = request()->except('_token', 'mode');

        $investigador = new InvInvestigador;
        $investigador->id_rol = 2;
        $investigador->id_periodo = $request->id_periodo;
        $investigador->id_usuario = $request->id_usuario;
        $investigador->save();

        Toastr::success('Registro guardado correctamente','Exito');

        return redirect()->route('investigacion-jd-comite.index');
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
    public function destroy(InvInvestigador $investigacion_jd_comite)
    {
        if($investigacion_jd_comite->asignacionEvaluacion->count() == '0')
        {
            $investigacion_jd_comite->delete();
            Toastr::success('Registro eliminado correctamente','Exito');
        }
        else {
            Toastr::warning('El registro no puede ser eliminado, ya que se encuentran registros relacionados.');
        }
        return redirect('investigacion-jd-comite');

    }

    public function evaluacionProtocolo(){
        $user = Auth::user();

        $protocolos =  Auth::user();
        // dd($protocolos->rolesInvestigador->where('id_rol',2));
        // dd($protocolos->rolesInvestigador->where($function($query[

        // ])));

        // $costo_id = Costo::where('programa_id', $getSeccion->modulo->programa_id)
        //                 ->where(function ($query) {
        //                     $query->where('tipo', '=', 'recursar modulo');
        //                 })->first();


        return view('investigacion.comite.evaluacion-protocolos');
    }
}
