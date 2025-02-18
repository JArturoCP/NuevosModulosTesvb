<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvProductose;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvAsignaEvaInf;
use App\Models\investigacion\InvPregInforme;
use App\Models\investigacion\InvAsignaInforme;
use App\Models\investigacion\InvSeguimientoAct;
use App\Models\investigacion\InvSeguimientoMeta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvSeguimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Seguimiento Informe|Investigacion Crear Seguimiento Informe|Investigacion Editar Seguimiento Informe|Investigacion Borrar Seguimiento Informe',['only' => ['index','show']]);
        $this->middleware('permission:Investigacion Crear Seguimiento Informe', ['only' => ['create','store']]);
        $this->middleware('permission:Investigacion Editar Seguimiento Informe', ['only' => ['edit','update']]);
        $this->middleware('permission:Investigacion Borrar Seguimiento Informe', ['only' => ['destroy']]);
    }

    public function index()
    {


        $preguntas = InvPregInforme::all();
        return view('investigacion.seguimientos.seguimiento', ['preguntas' => $preguntas]);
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
        $request->validate([
            'valores' => 'required|array',
            'valores.*' => 'required',
            'evidencia_cronograma' => 'required|array',
            'evidencia_cronograma.*' => 'required',
            'cumplimiento' => 'required',
            'comentarios_generales' => 'required',
        ]);

        $respondidas = 0;
        foreach ($request->evidencia_cronograma as $resultado) {
            if ($resultado == 10 || $resultado == 11) {
                $respondidas++;
            }
        }

        if ($respondidas == 0) {
            return redirect()->back()->withErrors(['evidencia_cronograma' => 'Debes responder al menos una pregunta con Sí o No.'])->withInput();
        }

        $id_asigna = $request->actualizar_informe;
        foreach ($request->evidencia_cronograma as $id_pregunta => $resultado) {
            InvAsignaEvaInf::create([
                'id_asigna_informes' => $id_asigna,
                'id_pregunta' => $id_pregunta,
                'id_resultado' => $resultado,
                'valor' => $request->valores[$id_pregunta],
            ]);
        }


        $inv_asigna_informes = InvAsignaInforme::find($id_asigna);
        $inv_asigna_informes->id_resultado = $request->cumplimiento;
        $inv_asigna_informes->comentario = $request->comentarios_generales;
        $inv_asigna_informes->save();

        Toastr::success('Su formulario ha sido contestado exitosamente', 'Éxito');
        return redirect()->route('investigacion.asignacion-evaluaciones.evaluacion');
    }




    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {
        //NO CAMBIAR ESTAS CONSULTAS
        // Obtener la asignación de informe
        $asignacion = InvAsignaInforme::find($id);
        // Obtener todas las preguntas de informes
        $preguntas = InvPregInforme::all();
        // Obtener información del protocolo y el informe asignado
        $informes_todo = InvProtocolo::join("inv_informes", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
            ->join("inv_asigna_informes", "inv_asigna_informes.id_informe", "=", "inv_informes.id_informe")
            ->where("inv_asigna_informes.id_asigna_informes", $id)
            ->first();

        $descripcionPE = DB::table('inv_asigna_informes')
            ->join('inv_informes', 'inv_asigna_informes.id_informe', '=', 'inv_informes.id_informe')
            ->join('inv_seguimiento_metas', 'inv_informes.id_informe', '=', 'inv_seguimiento_metas.id_informe')
            ->join('inv_protprod', 'inv_seguimiento_metas.id_protprod', '=', 'inv_protprod.id_protprod')
            ->join('inv_productose', 'inv_protprod.id_productoe', '=', 'inv_productose.id_productose')
            ->where('inv_asigna_informes.id_asigna_informes', '=', $id)
            ->whereRaw("inv_protprod.fecha >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
            ->whereRaw("inv_protprod.fecha <= curdate()")
            ->select('inv_seguimiento_metas.documento', 'inv_productose.descripcion_pe', 'inv_seguimiento_metas.cantidad_lograda', 'inv_seguimiento_metas.justificacion')
            ->get();

       // dd($descripcionPE);
        $actividades = DB::table('inv_asigna_informes')
            ->join('inv_informes', 'inv_asigna_informes.id_informe', '=', 'inv_informes.id_informe')
            ->join('inv_seguimiento_act', 'inv_informes.id_informe', '=', 'inv_seguimiento_act.id_informe')
            ->join('inv_actividades', 'inv_seguimiento_act.id_actividad', '=', 'inv_actividades.id_actividad')
            ->where('inv_asigna_informes.id_asigna_informes', '=', $id)
            ->whereRaw("inv_actividades.f_final >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
            ->whereRaw("inv_actividades.f_final <= curdate()")
            ->select('inv_seguimiento_act.documento', 'inv_actividades.descripcion', 'inv_seguimiento_act.cantidad_lograda', 'inv_seguimiento_act.justificacion', 'inv_actividades.etiqueta')
            ->get();

        //dd($actividades, $descripcionPE);

        return view('investigacion.seguimientos.seguimiento', compact('asignacion', 'preguntas', 'informes_todo', 'actividades', 'descripcionPE'));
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
