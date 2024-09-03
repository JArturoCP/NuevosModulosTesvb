<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
use App\Models\investigacion\InvActividad;
use App\Models\investigacion\InvAsignaInforme;
use App\Models\investigacion\InvComite;
use App\Models\investigacion\InvConvocatoria;
use App\Models\investigacion\InvInforme;
use App\Models\investigacion\InvInvestigador;
use App\Models\investigacion\InvPeriodoEnvioInf;
use App\Models\investigacion\InvProductose;
use App\Models\investigacion\InvProtocolo;
use App\Models\investigacion\InvSeguimientoAct;
use App\Models\investigacion\InvSeguimientoMeta;
use App\Models\investigacion\InvTipoInforme;
use App\Models\investigacion\InvResultado;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\investigacion\InvEstudiante;


class InvAsignarInformeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Investigacion Ver Asignacion de Informe|Investigacion Crear Asignacion de Informe|Investigacion Editar Asignacion de Informe|Investigacion Borrar Asignacion de Informe', ['only' => ['index', 'show']]);
        /*$this->middleware('permission:Investigacion Crear Asignacion de Informe', ['only' => ['create', 'store']]);
        $this->middleware('permission:Investigacion Editar Asignacion de Informe', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Investigacion Borrar Asignacion de Informe', ['only' => ['destroy']]);*/

        // $this->id_usuario = Session::get("id_docente");
        $this->id_usuario = auth()->user()->id;
    }


    public $id_usuario = 0;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //   dd($this->id_usuario);
        $query = InvInforme::query();

        $informesSinAsignar = $query->whereNotIn("id_informe", InvAsignaInforme::pluck("id_informe"))
            ->get();
        //dd($informesSinAsignar);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('protocolo', function($q) use ($search) {
                    $q->where('titulo', 'like', "%$search%");
                })
                    ->orWhereHas('tipoInforme', function($q) use ($search) {
                        $q->where('descripcion', 'like', "%$search%");
                    })
                    ->orWhereHas('protocolo.investigadorResponsable.user.gnralPersonal', function($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    });
            });

            $informesSinAsignar = $query->get(); // Ejecutar la consulta después de aplicar el filtro
        }

        $informesAsignados = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_resultado", "=", 3)
            ->with('asignacionInforme.comite.investigador.user')
            ->whereNull('inv_asigna_informes.deleted_at')
            ->get();

        $actividadesPorInforme = [];
        $evidenciasPorInforme = [];
        foreach ($informesSinAsignar as $informe) {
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

        foreach ($informesAsignados as $informe) {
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




        $active = 0;
        if(empty($request->convocatoriasCumplidos))
        {
            $informesCumplidos= InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
                ->where("inv_asigna_informes.id_resultado", "=", 12)
                ->get();
        }
        elseif($request->convocatoriasCumplidos == 'todos_periodos') {
            $informesCumplidos = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
                ->where("inv_asigna_informes.id_resultado", "=", 12)
                ->get();
            $active = 1;
        }
        else{
            $informesCumplidos= InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
                ->where("inv_informes.id_periodo_envio_inf",$request->convocatoriasCumplidos)
                ->where("inv_asigna_informes.id_resultado", "=", 12)
                ->get();
            $active = 1;
        }

        /*dd($request->convocatorias);
        $informesNoEnviadosNueva = InvProtocolo::leftjoin('inv_informes','inv_protocolos.id_protocolo','=','inv_informes.id_protocolo')
            ->where('inv_informes.id_periodo_envio_inf',18)
            ->whereNull('inv_informes.id_protocolo')
            ->select('inv_protocolos.*')
            ->get();*/

        if(empty($request->convocatoriasNoEnviadas))
        {
            $informesNoEnviadosNueva = InvProtocolo::leftJoin('inv_informes', function($join) {
                $join->on('inv_protocolos.id_protocolo', '=', 'inv_informes.id_protocolo')
                    /*->where('inv_informes.id_periodo_envio_inf', 18)*/;})
                ->whereNull('inv_informes.id_protocolo')
                ->select('inv_protocolos.*')
                ->get();
        }
        elseif($request->convocatoriasNoEnviadas == 'todos_periodos') {
            $informesNoEnviadosNueva = InvProtocolo::leftJoin('inv_informes', function($join) {
                $join->on('inv_protocolos.id_protocolo', '=', 'inv_informes.id_protocolo')
                    /*->where('inv_informes.id_periodo_envio_inf', 18)*/;})
                ->whereNull('inv_informes.id_protocolo')
                ->select('inv_protocolos.*')
                ->get();
            $active = 2;
        }
        else{
            $informesNoEnviadosNueva = InvProtocolo::leftJoin('inv_informes', function($join)  use ($request) {
                $join->on('inv_protocolos.id_protocolo', '=', 'inv_informes.id_protocolo')
                    ->where('inv_informes.id_periodo_envio_inf', $request->convocatoriasNoEnviadas);})
                ->whereNull('inv_informes.id_protocolo')
                ->select('inv_protocolos.*')
                ->get();
            $active = 2;
        }

        $convocatorias = InvPeriodoEnvioInf::all();


        $informesNoCumplidos= InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_resultado", "=", 13)
            ->get();

        $comites = InvComite::where('vigencia_fin','>=', now())
            ->join('inv_investigadores','inv_investigadores.id_investigador','inv_comite.id_investigador')
            ->join('users','users.id','inv_investigadores.id_usuario')
            ->join('gnral_personales','gnral_personales.tipo_usuario','users.id')
            ->get();

        $tiposInformes = InvTipoInforme::all();

        $investigadorAsignado = InvAsignaInforme::with('comite.investigador.user')->get();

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
        $urls = [];
        foreach ($informesSinAsignar as $informe) {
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
        foreach ($informesAsignados as $informe) {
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
        //dd($urls);
        $urls_protprod = [];
        foreach ($informesSinAsignar as $informe) {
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
        foreach ($informesAsignados as $informe) {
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
        //dd($urls_protprod);
        foreach ($informesSinAsignar as $informe) {
            $productos_esperados = InvProductose::select('descripcion_pe')
                ->join('inv_protprod', 'inv_productose.id_productose', '=', 'inv_protprod.id_productoe')
                ->join('inv_seguimiento_metas', 'inv_protprod.id_protprod', '=', 'inv_seguimiento_metas.id_protprod')
                ->join('inv_informes', 'inv_seguimiento_metas.id_informe', '=', 'inv_informes.id_informe')
                ->where('inv_informes.id_informe', $informe->id_informe)
                ->whereRaw("inv_protprod.fecha >= DATE_SUB(curdate(), INTERVAL 3 MONTH)")
                ->whereRaw("inv_protprod.fecha <= curdate()")
                ->get();
            //dd($productos_esperados);

            $descripciones_productos = [];
            foreach ($productos_esperados as $producto_esperado) {
                $descripciones_productos[] = $producto_esperado->descripcion_pe;
            }

            $informe->productos_esperados = $descripciones_productos;
        }
        foreach ($informesAsignados as $informe) {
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
        }
        $estudiantesColaboradores = [];
        foreach ($informesSinAsignar as $informe) {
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
        $estudiantesColaboradoresAsignados = [];
        foreach ($informesAsignados as $informe) {
            if ($informe->protocolo->investigadorestudiante->isNotEmpty()) {
                $estudiantes = InvEstudiante::
                    join('gnral_alumnos', 'inv_investigador_estudiante.id_usuario', '=', 'gnral_alumnos.id_usuario')
                    ->leftJoin('users', 'gnral_alumnos.id_usuario', '=', 'users.id')
                    ->select('gnral_alumnos.nombre', 'gnral_alumnos.apaterno', 'gnral_alumnos.amaterno', 'users.name')
                    ->where('inv_investigador_estudiante.id_protocolo', $informe->protocolo->id_protocolo)
                    ->whereNull('inv_investigador_estudiante.deleted_at')
                    ->get();

                $estudiantesColaboradoresAsignados[$informe->id_informe] = $estudiantes;
            } else {
                $estudiantesColaboradoresAsignados[$informe->id_informe] = [];
            }
        }

        $informesFinales = DB::table('inv_protocolos as p')
            ->join('inv_informes as inf', 'p.id_protocolo', '=', 'inf.id_protocolo')
            ->join('inv_investigadores as i', 'p.id_investigador', '=', 'i.id_investigador')
            ->join('users as u', 'i.id_usuario', '=', 'u.id')
            ->select('p.titulo', 'u.name as investigador', 'p.f_inicio', 'p.f_fin', 'inf.fecha_elaboracion')
            ->where('inf.id_tipo_informe', 2)
            ->get();

        $anios = DB::table('inv_informes')
            ->select(DB::raw('YEAR(fecha_elaboracion) as anio'))
            ->distinct()
            ->orderBy('anio', 'asc')
            ->pluck('anio');



        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];

        return view('investigacion.asignacion-evaluaciones.index', [
            'breadcrumbs' => $breadcrumbs,
            'informesSinAsignar' => $informesSinAsignar,
            'informesAsignados' => $informesAsignados,
            'actividadesPorInforme' => $actividadesPorInforme,
            'evidenciasPorInforme' => $evidenciasPorInforme,
            //'documentosPorInforme' => $documentosPorInforme,
            'informesCumplidos' => $informesCumplidos,
            'informesNoCumplidos' => $informesNoCumplidos,
            //'informeEvaluar' => $informeEvaluar,
            'comites' => $comites,
            'tiposInformes' => $tiposInformes,
            'investigadorAsignado' => $investigadorAsignado,
            'comentarios' => $comentarios,
            //'seguimiento_act' => $seguimiento_act,
            'urls'=> $urls,
            'urls_protprod'=> $urls_protprod,
            'estudiantesColaboradores' => $estudiantesColaboradores,
            'estudiantesColaboradoresAsignados'=> $estudiantesColaboradoresAsignados,
            'convocatorias'=>$convocatorias,
            'active' => $active,
            //'periodo_seleccionado' => $periodo_seleccionado,
            'informesNoEnviadosNueva' => $informesNoEnviadosNueva,
            'informesFinales' => $informesFinales,
            'anios' => $anios
        ]);

    }

    /*public function evaluaciones()
    {
        $informeEvaluar = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->join("inv_comite", "inv_comite.id_comite", "=", "inv_asigna_informes.id_comite")
            ->join("inv_investigadores", "inv_investigadores.id_investigador", "=", "inv_comite.id_investigador")
            ->where("inv_investigadores.id_usuario", $this->id_usuario)
            ->where("inv_asigna_informes.id_resultado", "=", 5)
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

        $productos_esperados_totales = [];

        foreach ($informeEvaluar as $informe) {
            $productos_esperados = InvProductose::select('descripcion_pe')
                ->join('inv_protprod', 'inv_productose.id_productose', '=', 'inv_protprod.id_productoe')
                ->join('inv_informes', 'inv_protprod.id_protocolo', '=', 'inv_informes.id_protocolo')
                ->where('inv_informes.id_informe', $informe->id_informe)
                ->get();

            $descripciones_productos = [];
            foreach ($productos_esperados as $producto_esperado) {
                $descripciones_productos[] = $producto_esperado->descripcion_pe;
            }

            $informe->productos_esperados = $descripciones_productos;


            $productos_esperados_totales[$informe->id_informe] = $descripciones_productos;
        }

        return view('investigacion.asignacion-evaluaciones.evaluacion', compact('actividadesPorInforme', 'evidenciasPorInforme', 'informeEvaluar', 'urls', 'productos_esperados_totales'));

    }*/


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

        //dd($request->all());

        if (is_null($request->id_comite)) {
            Toastr::error('Debes seleccionar un investigador del comité.', 'Error');
            return redirect()->back();
        }

        $request->validate([
            'id_informe' => 'required',
            'id_comite' => 'required',
        ]);

        $comite = InvComite::find($request->id_comite);
        $investigadorAsignado = $comite->investigador->user->gnralPersonal->nombre;

        $informe = InvInforme::find($request->id_informe);
        $investigadorResponsable = $informe->protocolo->investigadorResponsable->user->gnralPersonal->nombre;

        //$investigadorCarrera1 = $informe->protocolo->investigadorResponsable->user->informacionPersonal->horarioActual()->carrera;
        //$investigadorCarrera2 = $comite->investigador->user->informacionPersonal->horarioActual()->carrera;


        if ($investigadorAsignado === $investigadorResponsable) {
            Toastr::warning('No se puede asignar el informe al mismo investigador responsable', 'Advertencia');
            return redirect()->back();
        }
        //dd($investigadorCarrera2);
        /*if ($investigadorCarrera1 === $investigadorCarrera2) {
            Toastr::warning('No se puede asignar el informe a un investigador perteneciente a la misma carrera', 'Advertencia');
            return redirect()->back();
        }*/

        $idResultadoAsignado = InvResultado::where('descripcion_r', 'asignado')->value('id_resultado');

        $asignacion = InvAsignaInforme::create([
            'id_informe' => $request->id_informe,
            'id_comite' => $request->id_comite,
            'id_resultado' => $idResultadoAsignado,
            'comentario' => null,
        ]);

        if ($asignacion) {
            Toastr::success('Informe asignado correctamente', 'Éxito');
        } else {
            Toastr::error('Hubo un problema al asignar el informe', 'Error');
        }

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        /*$estudiantes = InvEstudiante::join('gnral_alumnos', 'inv_investigador_estudiante.id_usuario', '=', 'gnral_alumnos.id_usuario')
            ->leftJoin('users', 'gnral_alumnos.id_usuario', '=', 'users.id')
            ->select('gnral_alumnos.nombre', 'gnral_alumnos.apaterno', 'gnral_alumnos.amaterno')
            ->where('inv_investigador_estudiante.id_protocolo')
            ->get();

        $productosEsperados = InvProductose::join('inv_productose', 'inv_protprod.id_productoe', '=', 'inv_productose.id_productose')
            ->select('inv_productose.descripcion_pe')
            ->where('inv_protprod.id_protocolo')
            ->get();

        $actividades = InvActividad::select('descripcion')
            ->where('id_protocolo')
            ->get();

        $evidencias = InvActividad::select('etiqueta')
            ->where('id_protocolo')
            ->get();

        $justificacionesSeguimientosAct = InvSeguimientoAct::select('justificacion')
            ->where('id_informe')
            ->get();

        $justificacionesSeguimientosMetas = InvSeguimientoMeta::select('justificacion')
            ->where('id_informe')
            ->get();

        return view('investigacion.asignacion-evaluaciones.index', compact('estudiantes', 'productosEsperados', 'actividades', 'evidencias', ´justificacionesSeguimientosAct´, 'justificacionesSeguimientosMetas'));*/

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
    public function destroy(Request $request, $id)
    {
        $informeId = $request->input('informe_id');
        $asignacionId = $request->input('asignacion_id');

        if ($asignacionId) {
            $asignacion = InvAsignaInforme::findOrFail($asignacionId);

            if ($asignacion->id_resultado == 3) {
                $asignacion->delete();
                Toastr::success('Asignación eliminada correctamente', 'Éxito');
            } else {
                $asignacion->delete();
                Toastr::success('Asignación eliminada correctamente', 'Éxito');
            }
        }

        if ($informeId) {
            $informe = InvInforme::find($informeId);
            $seguimiento_act = InvSeguimientoAct::join('inv_informes','inv_seguimiento_act.id_informe','=','inv_informes.id_informe')
                ->where('inv_informes.id_informe',$informeId)
                ->get();
            //dd($seguimiento_act->all());

            $seguimiento_met  = InvSeguimientoMeta::join('inv_informes','inv_seguimiento_metas.id_informe','=','inv_informes.id_informe')
                ->where('inv_informes.id_informe',$informeId)
                ->get();

            if ($informe) {
                $informe->forceDelete();
                foreach ($seguimiento_act as $actividad) {
                    $actividad->forceDelete();
                }
                foreach ($seguimiento_met as $meta) {
                    $meta->forceDelete();
                }

                Toastr::success('Informe regresado correctamente', 'Éxito');
            } else {
                Toastr::error('El informe no pudo ser encontrado', 'Error');
            }
        }

        return redirect()->back();
    }
}
