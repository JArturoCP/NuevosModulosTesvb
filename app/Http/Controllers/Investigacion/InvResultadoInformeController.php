<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\GnralPersonal;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvAsignaEvaInf;
use App\Models\investigacion\InvAsignaInforme;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvPeriodoEnvioInf;
use App\Models\investigacion\InvPregInforme;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvSeguimientoAct;
use App\Models\investigacion\InvSeguimientoMeta;
use App\Models\investigacion\InvTipoInforme;
use App\Models\investigacion\InvResultado;
use Brian2694\Toastr\Facades\Toastr;
use Faker\Provider\Lorem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class InvResultadoInformeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:Ver-Resultado-EvaInforme|Crear-Resultado-EvaInforme|Editar-Resultado-EvaInforme|Borrar-Resultado-EvaInforme',['only' => ['index','show']]);
        $this->middleware('permission:Crear-Resultado-EvaInforme', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Resultado-EvaInforme', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Resultado-EvaInforme', ['only' => ['destroy']]);
    }

    public function index()
    {
        $hola = true;

        $personal= session('id_docente');   //Obtengo el id del usuario logueado

        //Es el id en gnral_personales de marisol(SuperAdmin)
        if($personal==275) {
            $protocolos = InvProtocolo::join('inv_investigadores', 'inv_protocolos.id_investigador', '=', 'inv_investigadores.id_investigador')
                ->join('users', 'inv_investigadores.id_usuario', '=', 'users.id')
                ->whereIn('inv_protocolos.id_protocolo', function ($query) {
                    $query->select('id_protocolo')->from('inv_informes');
                })
                ->join('inv_informes', 'inv_protocolos.id_protocolo', '=', 'inv_informes.id_protocolo')
                ->join('inv_periodo_envio_inf', 'inv_informes.id_periodo_envio_inf', '=', 'inv_periodo_envio_inf.id_periodo_envio_inf')
                ->select('inv_protocolos.*','users.name')
                ->Where('inv_periodo_envio_inf.fecha_fin', '>=', now())
                ->distinct()     // Evita duplicados
                ->get();
        }
        else if($personal !=275) {
            $protocolos = InvProtocolo::join('inv_investigadores', 'inv_protocolos.id_investigador', '=', 'inv_investigadores.id_investigador')
                ->join('users', 'inv_investigadores.id_usuario', '=', 'users.id')
                ->whereIn('inv_protocolos.id_protocolo', function ($query) {
                    $query->select('id_protocolo')->from('inv_informes');
                })
                ->join('inv_informes', 'inv_protocolos.id_protocolo', '=', 'inv_informes.id_protocolo')
                ->join('inv_periodo_envio_inf', 'inv_informes.id_periodo_envio_inf', '=', 'inv_periodo_envio_inf.id_periodo_envio_inf')
                ->select('inv_protocolos.*','users.name')
                ->where("users.id", auth()->user()->id)
                //variables de sesión.
                ->Where('inv_periodo_envio_inf.fecha_fin', '>=', now())
                ->distinct()     // Evita duplicados
                ->get();
        }

        $protocolos->map(function($protocolo){
            $informes = InvInforme::join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
                ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
                ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
                ->join('inv_periodo_envio_inf', 'inv_informes.id_periodo_envio_inf', '=', 'inv_periodo_envio_inf.id_periodo_envio_inf')
                //->where("users.id", auth()->user()->id)
                ->where('inv_informes.id_protocolo', $protocolo->id_protocolo)
                ->Where('inv_periodo_envio_inf.fecha_fin', '>=', now())
                ->select('inv_informes.*')
                ->get();

                $informes->map(function($informe){
                    $preguntas_eva = InvAsignaEvaInf::join('inv_asigna_informes','inv_asigna_eva_inf.id_asigna_informes','=','inv_asigna_informes.id_asigna_informes')
                        ->join('inv_informes','inv_asigna_informes.id_informe','=','inv_informes.id_informe')
                        ->join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
                        ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
                        ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
                        ->join('inv_preg_informes','inv_asigna_eva_inf.id_pregunta','inv_preg_informes.id_pregunta') //Hacer join a las preguntas y a los resultados de cumple o no cumple
                        ->where('inv_informes.id_informe','=',$informe->id_informe)
                        //->where("users.id", auth()->user()->id)
                        ->select('inv_asigna_eva_inf.*','inv_preg_informes.*')
                        ->get();
                    //dd($preguntas_eva);
                    $informe['preguntas_eva'] = $preguntas_eva;
                    return $informe;
                });

                $informes->map(function($informe){
                    $comentario_eva = InvAsignaInforme::join('inv_informes','inv_asigna_informes.id_informe','=','inv_informes.id_informe')
                        ->join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
                        ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
                        ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
                        ->where('inv_informes.id_informe','=',$informe->id_informe)
                        //->where("users.id", auth()->user()->id)
                        ->select('inv_asigna_informes.*')
                        ->get();
                    $informe['comentarios_eva'] = $comentario_eva;
                    //dd($comentario_eva);
                    return $informe;
                });

            $protocolo['informes'] = $informes;
            return $protocolo;
        });
        //dd($protocolos);

        if($personal==275)
            return view('investigacion.seguimientos.resultadoadmin', compact('protocolos'));
        elseif($personal!=275)
            return view('investigacion.seguimientos.resultadoinv', compact('protocolos'));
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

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
