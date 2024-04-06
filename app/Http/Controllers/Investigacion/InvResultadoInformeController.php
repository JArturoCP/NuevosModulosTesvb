<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvAsignaEvaInf;
use App\Models\investigacion\InvAsignaInforme;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvSeguimientoAct;
use App\Models\investigacion\InvSeguimientoMeta;
use App\Models\investigacion\InvTipoInforme;
use App\Models\investigacion\InvResultado;
use Brian2694\Toastr\Facades\Toastr;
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
        // Consulta para obtener los informes cumplidos
        $informesCumplidos = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
            ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
            ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
            ->where("users.id", auth()->user()->id)
            ->where("inv_asigna_informes.id_resultado", 3)
            ->select("inv_informes.*", "inv_asigna_informes.*", "inv_protocolos.*")
            ->get();

        // Consulta para obtener los informes no cumplidos
        $informesNoCumplidos = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
            ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
            ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
            ->where("users.id", auth()->user()->id)
            ->where("inv_asigna_informes.id_resultado", 4)
            ->select("inv_informes.*", "inv_asigna_informes.*", "inv_protocolos.*")
            ->get();

        // Consulta para obtener las preguntas, valores y respuestas de los informes cumplidos y no cumplidos
        $valores = [];
        foreach ($informesCumplidos as $informe) {
            $valores[$informe->id_asigna_informes] = DB::table('inv_preg_informes AS pi')
                ->select('pi.descripcion AS pregunta', 'ai.valor', 'r.descripcion_r AS respuesta')
                ->join('inv_asigna_eva_inf AS ai', 'pi.id_pregunta', '=', 'ai.id_pregunta')
                ->join('inv_resultados AS r', 'ai.id_resultado', '=', 'r.id_resultado')
                ->where('ai.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }
        foreach ($informesNoCumplidos as $informe) {
            $valores[$informe->id_asigna_informes] = DB::table('inv_preg_informes AS pi')
                ->select('pi.descripcion AS pregunta', 'ai.valor', 'r.descripcion_r AS respuesta')
                ->join('inv_asigna_eva_inf AS ai', 'pi.id_pregunta', '=', 'ai.id_pregunta')
                ->join('inv_resultados AS r', 'ai.id_resultado', '=', 'r.id_resultado')
                ->where('ai.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }

        // Consulta de comentariosConsulta
        $comentariosConsulta = [];
        foreach ($informesCumplidos as $informe) {
            $comentariosConsulta[$informe->id_asigna_informes] = DB::table('inv_asigna_informes AS ai')
                ->select('r.descripcion_r AS resultado_descripcion', 'ai.comentario')
                ->join('inv_resultados AS r', 'ai.id_resultado', '=', 'r.id_resultado')
                ->where('ai.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }
        foreach ($informesNoCumplidos as $informe) {
            $comentariosConsulta[$informe->id_asigna_informes] = DB::table('inv_asigna_informes AS ai')
                ->select('r.descripcion_r AS resultado_descripcion', 'ai.comentario')
                ->join('inv_resultados AS r', 'ai.id_resultado', '=', 'r.id_resultado')
                ->where('ai.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }

        return view('investigacion.seguimientos.resultado', compact('comentariosConsulta', 'informesCumplidos', 'informesNoCumplidos', 'valores'));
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
