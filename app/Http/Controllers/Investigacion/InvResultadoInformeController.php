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
        /*$informesCumplidos = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_resultado", "=", 3)
            ->get();*/
        $informesCumplidos = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
            ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
            ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
            ->where("users.id",auth()->user()->id,)
            ->where("inv_asigna_informes.id_resultado", "=", 3)
            ->select("inv_informes.*","inv_asigna_informes.*","inv_protocolos.*")
            ->get();

        //Se crea la consulta que obtiene los datos necesarios, ademas se coloca como condicion que solo se muestren los del usuario activo
        $informesNoCumplidos = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->join("inv_protocolos", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
            ->join("inv_investigadores", "inv_protocolos.id_investigador", "=", "inv_investigadores.id_investigador")
            ->join("users", "inv_investigadores.id_usuario", "=", "users.id")
            ->where("users.id",auth()->user()->id,)
            ->where("inv_asigna_informes.id_resultado", "=", 4)
            ->select("inv_informes.*","inv_asigna_informes.*","inv_protocolos.*")
            ->get();

        //dd($informesNoCumplidos);

        //Se crea un objeto llamado comentarios para almacenar los mismos dentro de su posición asignada por el id del informe
        $comentarios = [];
        foreach ($informesCumplidos as $informe) {
            $comentarios[$informe->id_asigna_informes] = InvAsignaInforme::select('comentario')
                ->where('id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }
        foreach ($informesNoCumplidos as $informe) {
            $comentarios[$informe->id_asigna_informes] = InvAsignaInforme::select('comentario')
                ->where('id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }

        /*$preguntas = [];
        foreach ($informesCumplidos as $informe) {
            $preguntas[$informe->id_asigna_informes] = InvAsignaEvaInf::select('descripcion')
                ->join('inv_preg_informes','inv_asigna_eva_inf.id_pregunta','inv_preg_informes.id_pregunta')
                ->where('inv_asigna_eva_inf.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }
        foreach ($informesNoCumplidos as $informe) {
            $preguntas[$informe->id_asigna_informes] = InvAsignaEvaInf::select('descripcion')
                ->join('inv_preg_informes','inv_asigna_eva_inf.id_pregunta','inv_preg_informes.id_pregunta')
                ->where('inv_asigna_eva_inf.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }*/

        //se crea el objeto valores para almacenar los valores de las preguntas, estos
        //valores se colocan en la posición del objeto segun el id del asigna informe
        //Para hacer eso se crea un foreach que recorre los informes cumplidos y no cumplidos y en cada iteracion crea el espacio correspondiente dentro del objeto valores
        $valores = [];
        foreach ($informesCumplidos as $informe) {
            $valores[$informe->id_asigna_informes] = InvAsignaEvaInf::select('descripcion','valor')
                ->join('inv_preg_informes','inv_asigna_eva_inf.id_pregunta','inv_preg_informes.id_pregunta')
                ->where('inv_asigna_eva_inf.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }

        foreach ($informesNoCumplidos as $informe) {
            $valores[$informe->id_asigna_informes] = InvAsignaEvaInf::select('descripcion','valor')
                ->join('inv_preg_informes','inv_asigna_eva_inf.id_pregunta','inv_preg_informes.id_pregunta')
                ->where('inv_asigna_eva_inf.id_asigna_informes', $informe->id_asigna_informes)
                ->get();
        }
        //dd($comentarios, $valores);



        return view('investigacion.seguimientos.resultado', compact('comentarios', 'informesCumplidos', 'informesNoCumplidos', 'valores'));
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
