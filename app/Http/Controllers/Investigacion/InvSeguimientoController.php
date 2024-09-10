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
use DB;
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
        // Obtener la asignación de informe
        $asignacion = InvAsignaInforme::find($id);

        // Obtener todas las preguntas de informes
        $preguntas = InvPregInforme::all();

        // Obtener metas y actividades relacionadas con el informe
        //$metas = $this->obtenerMetas($id);
        $actividades = $this->obtenerActividades($id);

        $listas = $this->actividadesLista($id);


        // Obtener información del protocolo y el informe asignado
        $informes_todo = InvProtocolo::join("inv_informes", "inv_informes.id_protocolo", "=", "inv_protocolos.id_protocolo")
            ->join("inv_asigna_informes", "inv_asigna_informes.id_informe", "=", "inv_informes.id_informe")
            ->where("inv_asigna_informes.id_asigna_informes", $id)
            ->first();

        // Obtener la descripción de los productos relacionados con el protocolo
        //$descripcionPE = $this->obtenerDescripcionPE($informes_todo->id_protocolo);

        $descripcionPE= InvProductose::join('inv_protprod','inv_productose.id_productose', '=', 'inv_protprod.id_productoe')
            ->join('inv_seguimiento_metas', 'inv_protprod.id_protprod', '=', 'inv_seguimiento_metas.id_protprod')
            ->join('inv_informes', 'inv_seguimiento_metas.id_informe', '=', 'inv_informes.id_informe')
            ->join('inv_asigna_informes', 'inv_informes.id_informe', '=', 'inv_asigna_informes.id_informe')
            ->where('inv_asigna_informes.id_asigna_informes', '=', $id)
            ->whereRaw("inv_protprod.fecha >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
            ->whereRaw("inv_protprod.fecha <= curdate()")
            ->get();

        //dd($descripcionPE);

        // Inicializar el arreglo de URLs de documentos
        $urls = [];


        if ($informes_todo) {

            $documentos = InvSeguimientoAct::select('documento')
                ->join('inv_actividades', 'inv_seguimiento_act.id_actividad', '=', 'inv_actividades.id_actividad')
                ->join('inv_asigna_informes', 'inv_seguimiento_act.id_informe', '=', 'inv_asigna_informes.id_informe')
                ->where('inv_asigna_informes.id_asigna_informes', $informes_todo->id_asigna_informes)
                //->whereNull('inv_seguimiento_act.deleted_at') //si tiene un borrado suave se quitara de la tabla (no se mostrara en la tabla)
                ->whereRaw("inv_actividades.f_final >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                ->whereRaw("inv_actividades.f_final <= curdate()")
                ->pluck('documento')
                ->toArray();


            $docUrls = [];
            foreach ($documentos as $doc) {
                $docUrls[] = Storage::url($doc);
            }


            $urls[$informes_todo->id_asigna_informes] = $docUrls;
        }

        $urls_protprod = [];


        if ($informes_todo) {

            $documentos = InvSeguimientoMeta::select('documento')
                ->join('inv_protprod', 'inv_seguimiento_metas.id_protprod', '=', 'inv_protprod.id_protprod')
                ->join('inv_asigna_informes', 'inv_seguimiento_metas.id_informe', '=', "inv_asigna_informes.id_informe")
                ->where('inv_asigna_informes.id_asigna_informes', $informes_todo->id_asigna_informes)
                //->whereNull('inv_seguimiento_metas.deleted_at') //si tiene un borrado suave se quitara de la tabla (no se mostrara en la tabla)
                ->where(function ($query) use ($informes_todo) {
                    $query->whereRaw("inv_protprod.fecha >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                        ->whereRaw("inv_protprod.fecha <= curdate()");
                })
                ->pluck('documento')
                ->toArray();


            $docUrls = [];
            foreach ($documentos as $doc) {
                $docUrls[] = Storage::url($doc);
            }


            $urls_protprod[$informes_todo->id_asigna_informes] = $docUrls;
        }
        //dd($urls_protprod);


        return view('investigacion.seguimientos.seguimiento', compact('asignacion', 'preguntas', 'informes_todo', 'actividades','listas' ,'descripcionPE', 'urls', 'urls_protprod'));
    }


    private function obtenerMetas($id_asigna_informes)
    {
        return DB::table('inv_seguimiento_metas')
            ->select('cantidad_lograda', 'justificacion')
            ->where('id_informe', function ($query) use ($id_asigna_informes) {
                $query->select('id_informe')
                    ->from('inv_asigna_informes')
                    ->where('id_asigna_informes', $id_asigna_informes);
            })
            ->whereRaw('DATE(fecha) BETWEEN DATE_SUB(CURDATE(), INTERVAL 3 MONTH) AND CURDATE()')
            ->get();
    }

    private function actividadesLista($id_asigna_informes)
    {
        return DB::table('inv_actividades')
            ->select('inv_actividades.etiqueta')
            ->join('inv_protocolos', 'inv_actividades.id_protocolo', '=', 'inv_protocolos.id_protocolo')
            ->join('inv_informes', 'inv_protocolos.id_protocolo', '=', 'inv_informes.id_protocolo')
            ->join('inv_asigna_informes', 'inv_informes.id_informe', '=', 'inv_asigna_informes.id_informe')
            ->where('inv_asigna_informes.id_asigna_informes', $id_asigna_informes)
            ->whereRaw('inv_actividades.f_final >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)')
            ->whereRaw('inv_actividades.f_final <= CURDATE()')
            ->get();
    }




    private function obtenerActividades($id_asigna_informes)
    {
        return DB::table('inv_seguimiento_act as sa')
            ->select('a.descripcion AS actividad_descripcion', 'sa.cantidad_lograda', 'sa.justificacion')
            ->join('inv_actividades as a', 'sa.id_actividad', '=', 'a.id_actividad')
            ->join('inv_asigna_informes as ai', 'sa.id_informe', '=', 'ai.id_informe')
            ->where('ai.id_asigna_informes', $id_asigna_informes)
            ->whereRaw("a.f_final >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)")
            ->whereRaw("a.f_final <= CURDATE()")
            ->get();
    }




    private function obtenerDescripcionPE($id_asign_informes)
    {
        /*return DB::table('inv_productose')
            ->select('descripcion_pe')
            ->join('inv_protprod', 'inv_productose.id_productose', '=', 'inv_protprod.id_productoe')
            ->where('inv_protprod.id_asigna_informes', $id_asign_informes)
            ->get();*/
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
