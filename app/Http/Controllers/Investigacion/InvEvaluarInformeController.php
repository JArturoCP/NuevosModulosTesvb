<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\investigacion\InvActividad;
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
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\investigacion\InvEstudiante;

class InvEvaluarInformeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Seguimiento Informe|Investigacion Crear Seguimiento Informe|Investigacion Editar Seguimiento Informe|Investigacion Borrar Seguimiento Informe', ['only' => ['index', 'show']]);
        $this->middleware('permission:Investigacion Crear Seguimiento Informe', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Seguimiento Informe', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Seguimiento Informe', ['only' => ['destroy']]);

        // $this->id_usuario = Session::get("id_docente");
        $this->id_usuario = auth()->user()->id;
    }


    public $id_usuario = 0;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $informeEvaluar = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->join("inv_comite", "inv_comite.id_comite", "=", "inv_asigna_informes.id_comite")
            ->join("inv_investigadores", "inv_investigadores.id_investigador", "=", "inv_comite.id_investigador")
            ->where("inv_investigadores.id_usuario", $this->id_usuario)
            ->where("inv_asigna_informes.id_resultado", "=", 3)
            ->with('asignacionInforme.comite.investigador.user')
            ->whereNull('inv_asigna_informes.deleted_at')
            ->get();

        $actividadesPorInforme = [];
        $evidenciasPorInforme = [];

        foreach ($informeEvaluar as $informe) {
            $actividades = InvActividad::select('descripcion')
                ->join('inv_informes', 'inv_actividades.id_protocolo', '=', 'inv_informes.id_protocolo')
                ->where('inv_informes.id_informe', $informe->id_informe)
                ->where(function ($query) use ($informe) {
                    $query->whereRaw("inv_actividades.f_final >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                        ->whereRaw("inv_actividades.f_final <= curdate()");
                })
                ->get();

            $actividadesPorInforme[$informe->id_informe] = $actividades;

            $evidencias = InvActividad::select('etiqueta')
                ->join('inv_informes', 'inv_actividades.id_protocolo', '=', 'inv_informes.id_protocolo')
                ->where('inv_informes.id_informe', $informe->id_informe)
                ->where(function ($query) use ($informe) {
                    $query->whereRaw("inv_actividades.f_final >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                        ->whereRaw("inv_actividades.f_final <= curdate()");
                })
                ->get();

            $evidenciasPorInforme[$informe->id_informe] = $evidencias;
        }

        $urls = [];

        foreach ($informeEvaluar as $informe) {
            $documentos = InvSeguimientoAct::select('documento')
                ->join('inv_informes', 'inv_seguimiento_act.id_informe', '=', 'inv_informes.id_informe')
                ->join('inv_actividades', 'inv_seguimiento_act.id_actividad', '=', 'inv_actividades.id_actividad')
                ->where('inv_informes.id_informe', $informe->id_informe)
                ->where(function ($query) use ($informe) {
                    $query->whereRaw("inv_actividades.f_final >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                        ->whereRaw("inv_actividades.f_final <= curdate()");
                })
                ->pluck('documento')
                ->toArray();

            $docUrls = [];
            foreach ($documentos as $doc) {
                $docUrls[] = Storage::url($doc);
            }

            $urls[$informe->id_informe] = $docUrls;
        }

        $urls_protprod = [];

        foreach ($informeEvaluar as $informe) {
            $documentos = InvSeguimientoMeta::select('documento')
                ->join('inv_protprod', 'inv_seguimiento_metas.id_protprod', '=', 'inv_protprod.id_protprod')
                ->where('inv_seguimiento_metas.id_informe', $informe->id_informe)
                ->where(function ($query) use ($informe) {
                    $query->whereRaw("inv_protprod.fecha >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                        ->whereRaw("inv_protprod.fecha <= curdate()");
                })
                ->pluck('documento')
                ->toArray();

            $docUrls = [];
            foreach ($documentos as $doc) {
                $docUrls[] = Storage::url($doc);
            }

            $urls_protprod[$informe->id_informe] = $docUrls;
        }

        $productos_esperados_totales = [];

        foreach ($informeEvaluar as $informe) {
            $productos_esperados = InvProductose::select('descripcion_pe')
                ->join('inv_protprod', 'inv_productose.id_productose', '=', 'inv_protprod.id_productoe')
                ->join('inv_seguimiento_metas', 'inv_protprod.id_protprod', '=', 'inv_seguimiento_metas.id_protprod')
                ->join('inv_informes', 'inv_seguimiento_metas.id_informe', '=', 'inv_informes.id_informe')
                ->where('inv_informes.id_informe', $informe->id_informe)
                ->whereRaw("inv_protprod.fecha >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                ->whereRaw("inv_protprod.fecha <= curdate()")
                ->get();

            $descripciones_productos = [];
            foreach ($productos_esperados as $producto_esperado) {
                $descripciones_productos[] = $producto_esperado->descripcion_pe;
            }

            $informe->productos_esperados = $descripciones_productos;


            $productos_esperados_totales[$informe->id_informe] = $descripciones_productos;
        }

        $estudiantesColaboradores = [];
        foreach ($informeEvaluar as $informe) {
            if ($informe->protocolo->investigadorestudiante->isNotEmpty()) {
                $estudiantes = InvEstudiante::
                     join('gnral_alumnos', 'inv_investigador_estudiante.id_usuario', '=', 'gnral_alumnos.id_usuario')
                    ->leftJoin('users', 'gnral_alumnos.id_usuario', '=', 'users.id')
                    ->select('gnral_alumnos.nombre', 'gnral_alumnos.apaterno', 'gnral_alumnos.amaterno', 'users.name')
                    ->where('inv_investigador_estudiante.id_protocolo', $informe->protocolo->id_protocolo)
                    ->whereNull('inv_investigador_estudiante.deleted_at')
                    ->get();

                $estudiantesColaboradores[$informe->id_informe] = $estudiantes;
            } else {
                $estudiantesColaboradores[$informe->id_informe] = [];
            }
        }

        return view('investigacion.asignacion-evaluaciones.evaluacion', compact('actividadesPorInforme', 'evidenciasPorInforme', 'informeEvaluar', 'urls', 'productos_esperados_totales', 'urls_protprod', 'estudiantesColaboradores'));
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
    public function destroy($id)
    {
        //
    }
}
