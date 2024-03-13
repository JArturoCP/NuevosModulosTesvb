<?php

namespace App\Http\Controllers\Investigacion;

use App\Http\Controllers\Controller;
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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class InvAsignarInformeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Ver-Asignacion-Informe|Crear-Asignacion-Informe|Editar-Asignacion-Informe|Borrar-Asignacion-Informe',['only' => ['index','show']]);
        $this->middleware('permission:Crear-Asignacion-Informe', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Asignacion-Informe', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Asignacion-Informe', ['only' => ['destroy']]);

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

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('protocolo', function($q) use ($search) {
                    $q->where('titulo', 'like', "%$search%");
                })
                    ->orWhereHas('tipoInforme', function($q) use ($search) {
                        $q->where('descripcion', 'like', "%$search%");
                    })
                    ->orWhereHas('protocolo.investigadorResponsable.user', function($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    });
            });
        }

        $informesSinAsignar = $query->whereNotIn("id_informe", InvAsignaInforme::pluck("id_informe"))
            ->get();
        //dd($informesSinAsignar);

      //select * from inv_informes join inv_asigna_informes on inv_informes.id_informe=inv_asigna_informes.id_informe
        //// where inv_asigna_informes.id_resultado=5;

        $informesAsignados = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_resultado", "=", 5)
            ->with('asignacionInforme.comite.investigador.user')
            ->get();

        //Esto es para que cada miembro del comité pueda ver su propio informe que le asignaron, pero falta que los usuarios con mayor
        //rango puedan ver todos.
        /*$informesAsignados = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_resultado", "=", 5)
            ->whereHas('asignacionInforme', function ($query) {
                $query->whereHas('comite', function ($query) {
                    $query->whereHas('investigador', function ($query) {
                        $query->where('id_usuario', $this->id_usuario);
                    });
                });
            })
            ->get();*/


        //dd($informesAsignados);

        $informeEvaluar = InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->join("inv_comite", "inv_comite.id_comite","inv_asigna_informes.id_comite")
            ->join("inv_investigadores", "inv_investigadores.id_investigador","inv_comite.id_investigador")
            ->where("inv_investigadores.id_usuario",$this->id_usuario)
            ->where("inv_asigna_informes.id_resultado", "=", 5)
            ->with('asignacionInforme.comite.investigador.user')
            ->get();


        $informesCumplidos= InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_resultado", "=", 3)
            ->get();
        //dd($informesCumplidos);

        $informesNoCumplidos= InvInforme::join("inv_asigna_informes", "inv_informes.id_informe", "=", "inv_asigna_informes.id_informe")
            ->where("inv_asigna_informes.id_resultado", "=", 4)
            ->get();
        //dd($informesNoCumplidos);


        /*$informeEvaluar=InvAsignaInforme::join("inv_informes", "inv_informes.id_informe","inv_asigna_informes.id_informe")
            ->join("inv_comite", "inv_comite.id_comite","inv_asigna_informes.id_comite")
            ->join("inv_investigadores", "inv_investigadores.id_investigador","inv_comite.id_investigador")
            ->where("inv_investigadores.id_usuario",$this->id_usuario)
            ->get();*/

        /*dd($informeEvaluar);*/

        $comites = InvComite::with('investigador.user')->where('vigencia_fin', '>=', now())->get();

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

        $breadcrumbs = [
            ['link' => '/home', 'name' => 'Inicio'],
        ];

        return view('investigacion.asignacion-evaluaciones.index', [
            'breadcrumbs' => $breadcrumbs,
            'informesAsignados' => $informesAsignados,
            'informesSinAsignar' => $informesSinAsignar,
            'informesCumplidos' => $informesCumplidos,
            'informesNoCumplidos' => $informesNoCumplidos,
            'informeEvaluar' => $informeEvaluar,
            'comites' => $comites,
            'tiposInformes' => $tiposInformes,
            'investigadorAsignado' => $investigadorAsignado,
            'comentarios' => $comentarios,
        ]);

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
        $investigadorAsignado = $comite->investigador->user->name;

        $informe = InvInforme::find($request->id_informe);
        $investigadorResponsable = $informe->protocolo->investigadorResponsable->user->name;

        if ($investigadorAsignado === $investigadorResponsable) {
            Toastr::warning('No se puede asignar el informe al mismo investigador responsable', 'Advertencia');
            return redirect()->back();
        }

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
    public function destroy($id)
    {
        //
    }
}
