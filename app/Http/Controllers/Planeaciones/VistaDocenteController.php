<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\GnralMaterias;
use App\Models\GnralPeriodoCarreras;
use App\Models\plandiscapacidad_descripciones;
use App\Models\Planeaciones\DiscapacidadDescripcion;
use App\Models\Planeaciones\Plan_ejes;
use App\Models\Planeaciones\Plan_factores;
use App\Models\Planeaciones\Plan_sistema_evaluacion;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanEncabezado;
use App\Models\Planeaciones\PlanProyectoPractica;
use App\Models\Planeaciones\PlanResDiagnostico;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanTemario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class VistaDocenteController extends Controller
{
    public function index(Request $request)
    {
        //return "prueba";
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'),session('id_periodo'));
        $materias_carrera = GnralMaterias::materias_carrera( session('id_docente'), session('id_periodo'));

        $id_temario = session('id_temario');
        $grupo = session('grupo');
        $id_periodo = session('id_periodo');
        $id_materia = session('id_materia');



        return view('planeaciones.vista_docente.index', compact('vista_docente', 'materias_carrera'));

    }

    protected function Listarcarrera(Request $request, $id_carrera)
    {
        $id_periodo_carrera=GnralPeriodoCarreras::where([
            ['id_periodo',session('id_periodo')],
            ['id_carrera',$id_carrera]
        ])->first();

        session(["id_periodo_carrera"=>$id_periodo_carrera->id_periodo_carrera]);
        session(["id_carrera"=>$id_carrera]);

        $encabezado = PlanEncabezado::where('id_carrera', $id_carrera)->get();
        //return $encabezado;
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'), session('id_periodo'));

        $materias_docente = GnralMaterias::materias_docente( session('id_docente'), session('id_periodo'), $id_carrera);
        //dd($vista_docente);
        $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo')])->get();
        //return $planEncabezado;
        $materias = PlanEncabezado::materias_docente($id_carrera);
        $materiasGrup = $materias->groupBy('descripcion');

        //return compact("vista_docente", "materias_docente", "materias", "materiasGrup");
        //return $materias_docente;
       // dd($materias_docente);
        return view("planeaciones.vista_docente.planear", compact("vista_docente", "materias", "materias_docente"));
    }


    public function datos_matDoc(Request $request, $id_temario, $grupo)
    {
        //dd($request->all());

        $periodo = session('id_periodo');

//dd($periodo);

        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia); // datos de materia
        $subtemas =PlanTemario::temas($temario->id_materia);
        $vista_docente = GnralMaterias::vista_docente(session('id_docente'), session('id_periodo'));

        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'),  session('id_docente'), $grupo);
        $fechas_no_laborales = Planeacion::fechas_no_laborales( session('id_docente'), session('id_periodo'), session('id_periodo_carrera'),$grupo,$temario->id_materia);


        //dd($vista_docente);
        $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();

        $sesion = Planeacion::actividades_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);

        $factores = Plan_factores::select("id_factor","desc_factor")->get()->pluck("desc_factor","id_factor");
        $ejes = plan_ejes::all();
       // $sistema_evaluacion = plan_sistema_evaluacion::all();
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo);
        $pp = Planeacion::proyectoPractica($id_temario, $grupo);
        $productos_sesion = Planeacion::productos_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );

        $subtemas_sesion = Planeacion::subtemas_sesion($id_temario, $periodo,  session('id_carrera'), $grupo );
        $estrategias_sesion = Planeacion::estrategias_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo );
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);

        foreach($sesion as $ss){
            $total_p = 0;
            $total_t = 0;
            foreach($ss as $s){
                // Sumar las horas de práctica
                if($s->horas_practica) {
                    $total_p += $s->horas_practica;
                }

                // Sumar las horas de teoría
                if($s->horas_teoria) {
                    $total_t += $s->horas_teoria;
                }
            }
            // Asignar los totales al array
            $ss['total_t'] = $total_t;
            $ss['total_p'] = $total_p;
        }

        foreach ($fecha_eva as $key => $fecha )
        {
            foreach ($fecha as $key => $f) {
                $fecha_eval = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $fecha_rev = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $fechaa_ent = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');
                $f['fecha_evaluacion'] = $fecha_eval;
                $f['fecha_revision'] = $fecha_rev;
                $f['fecha_entrega'] = $fechaa_ent;
            }
        }
        foreach ($fechas_sesion as $key => $fecha ) {
            foreach ($fecha as $key => $f) {
                $fechaa = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
                $f['fecha_sesion'] = $fechaa;
            }
        }
        foreach ($productos_sesion as $key => $producto) {
            foreach ($producto as $key => $p) {
                $fecha = Carbon::createFromFormat('Y-m-d', $p->fecha_sesion)->format('d-m-Y');
                $p['fecha_sesion'] = $fecha;
            }
        }
        foreach ($subtemas_sesion as $key => $sub) {
            foreach ($sub as $key => $s) {
                $fecha = Carbon::createFromFormat('Y-m-d', $s->fecha_sesion)->format('d-m-Y');
                $s['fecha_sesion'] = $fecha;
            }
        }
        foreach ($estrategias_sesion as $key => $est) {
            foreach ($est as $key => $e) {
                $fecha = Carbon::createFromFormat('Y-m-d', $e->fecha_sesion)->format('d-m-Y');
                $e['fecha_sesion'] = $fecha;
            }
        }
        if (count($planEncabezado)==0) {
            $encabezado = PlanEncabezado::firstOrCreate([
                'id_carrera' => session('id_carrera'),
                'id_periodo' => session('id_periodo'),
                'id_temario' => $id_temario,
                'grupo' => $grupo,
                'id_personal' =>  session('id_docente')
            ]);


            //$planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();
        }


        //$sistema_eva= plan_sistema_evaluacion::getFactoresPonderacion($id_unidad,$grupo,28);

        $grupo = substr($grupo,2,1);

        //$descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)->first();
        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();



<<<<<<< HEAD
        // $sessions = PlanSecuenciaDidactica::with([
           // 'encabezado.temario.unidades',
            //'estrategias',
        // 'productos'
        //])->get()->groupBy(function ($secuencia) {
        //  return optional($secuencia->encabezado->temario->unidades->first())->nombre;
        //})->map(function ($items, $unidad) {
        //  return $items->map(function ($secuencia) {
        //      $estrategia = $secuencia->estrategias->first();
        //      $producto = $secuencia->productos->first();
        //      return [
        //          'sesion' => $secuencia->numero_sesion,
        //          'fecha_sesion' => $secuencia->fecha_sesion,
        //          'estrategia' => optional($estrategia)->estrategias,
        //          'producto' => optional($producto)->descripcion,
        //          'id_secuencia' => $secuencia->id_secuencia,
        //      ];
        //  });
        //});
=======
        /*$sessions = PlanSecuenciaDidactica::with([
            'encabezado.temario.unidades',
            'estrategias',
            'productos'
        ])->get()->groupBy(function ($secuencia) {
            return optional($secuencia->encabezado->temario->unidades->first())->nombre;
        })->map(function ($items, $unidad) {
            return $items->map(function ($secuencia) {
                $estrategia = $secuencia->estrategias->first();
                $producto = $secuencia->productos->first();
                return [
                    'sesion' => $secuencia->numero_sesion,
                    'fecha_sesion' => $secuencia->fecha_sesion,
                    'estrategia' => optional($estrategia)->estrategias,
                    'producto' => optional($producto)->descripcion,
                    'id_secuencia' => $secuencia->id_secuencia,
                ];
            });
        });*/
>>>>>>> 47971511d9b2e5aca315b9289b44ee526214a696


        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $result = DB::table('eva_carga_academica AS e')
            ->join('gnral_alumnos AS a', 'e.id_alumno', '=', 'a.id_alumno')
            ->leftJoin('eva_validacion_de_cargas AS v', function($join) {
                $join->on('e.id_alumno', '=', 'v.id_alumno')
                    ->on('e.id_periodo', '=', 'v.id_periodo');
            })
            ->where('e.id_periodo', $periodo)
            ->where('e.id_status_materia', 1)
            ->where('e.id_materia', $temario->id_materia)
            ->where('e.grupo', $grupo)
            ->whereNotExists(function($query) {
                $query->select(DB::raw(1))
                    ->from('eva_validacion_de_cargas AS v')
                    ->whereColumn('v.id_alumno', 'e.id_alumno')
                    ->whereColumn('v.id_periodo', 'e.id_periodo')
                    ->where('v.estado_validacion', 8); // Excluir alumnos con estado_validacion = 8
            })
            ->selectRaw('COUNT(*) AS total_alumnos')
            ->selectRaw("COUNT(CASE WHEN a.genero = 'M' THEN 1 END) AS estudiantes_hombres")
            ->selectRaw("COUNT(CASE WHEN a.genero = 'F' THEN 1 END) AS estudiantes_mujeres")
            ->selectRaw("COUNT(CASE WHEN e.id_tipo_curso = 2 THEN 1 END) AS estudiantes_repeticion")
            ->selectRaw("COUNT(CASE WHEN e.id_tipo_curso = 3 THEN 1 END) AS estudiantes_especial")
            ->selectRaw("COUNT(CASE WHEN a.discapacidad = 2 THEN 1 END) AS estudiantes_discapacidad")
            ->selectRaw("COUNT(CASE WHEN v.estado_validacion = 1 THEN 1 END) AS validaciones_aprobadas")
            ->selectRaw("COUNT(CASE WHEN v.estado_validacion = 2 THEN 1 END) AS validaciones_rechazadas")
            ->first();



        //dd($result);


        $registros = Plan_sistema_evaluacion::where('id_encabezado', $id_temario)->get();




        //dd($sistema_eva);
        //return view("vista_docente.modal_planear", compact("datos_materia_docente", "fechas_no_laborales", "vista_docente", "datos_mat", "planEncabezado", "sesion", "fechas_no_laborales", "fechas_sesion", "productos_sesion", "subtemas_sesion", "estrategias_sesion", "contenido", "fecha_eva", "pp", "subtemas", "result","ejes","factores"));
        return view('planeaciones.vista_docente.modal_planear', compact(
            'datos_materia_docente', 'fechas_no_laborales', 'vista_docente', 'datos_mat',
            'planEncabezado', 'sesion', 'fechas_no_laborales', 'fechas_sesion',
            'productos_sesion', 'subtemas_sesion', 'estrategias_sesion', 'contenido',
            'fecha_eva', 'pp', 'subtemas', 'result', 'ejes', 'factores', 'id_temario','grupo','descripcion'
        ,'descripciondiagnostico','registros'
        ));

    }


   function guardarDescripcionDiscapacidad($id_temario, $grupo)
    {
        request()->validate([
            'descripcion' => 'required|string'
        ]);

        $descripcion = new DiscapacidadDescripcion();
        $descripcion->id_temario = $id_temario;
        $descripcion->grupo = $grupo;
        $descripcion->descripcion = request('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción guardada con éxito.');
    }

    public function editarDescripcionDiscapacidad($id_temario, $grupo) {
        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        return view('vista_docente.modal_editar_discapacidad', compact('descripcion', 'id_temario', 'grupo'));
    }

    public function actualizarDescripcionDiscapacidad(Request $request, $id_temario, $grupo) {
        $request->validate([
            'descripcion' => 'required|string|max:1000',
        ]);

        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $descripcion->descripcion = $request->input('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción actualizada con éxito');
    }

    public function guardarDescripcionDiagnostico(Request $request, $id_temario, $grupo)
    {
        $request->validate([
            'descripcion' => 'required|string'
        ]);

        PlanResDiagnostico::create([
            'id_temario' => $id_temario,
            'grupo' => $grupo,
            'descripcion' => $request->descripcion
        ]);

        return redirect()->back()->with('success', 'Descripción guardada con éxito.');
    }

    public function actualizarDescripcionDiagnostico(Request $request, $id_temario, $grupo)
    {
        $request->validate([
            'descripcion' => 'required|string|max:1000',
        ]);

        $descripcion = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $descripcion->descripcion = $request->input('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción actualizada con éxito');
    }


    public function eliminarSistemaEvaluacion(Request $request)
    {
        $id_unidad = $request->input('id_unidad');
        $id_encabezado = $request->input('id_encabezado');

        Plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        return redirect()->back()->with('success', 'Registros eliminados con éxito.');
    }
}
