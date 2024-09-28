<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\GnralMaterias;
use App\Models\GnralPeriodoCarreras;
use App\Models\plandiscapacidad_descripciones;
use App\Models\Planeaciones\DiscapacidadDescripcion;
use App\Models\Planeaciones\Plan_ejes;
use App\Models\Planeaciones\Plan_factores;
use App\Models\Planeaciones\plan_sistema_evaluacion;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanEncabezado;
use App\Models\Planeaciones\PlanEstrategia;
use App\Models\Planeaciones\PlanProyectoPractica;
use App\Models\Planeaciones\PlanResDiagnostico;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanSubtema;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use App\Models\Planeaciones\PlanIndices;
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
        $periodo = session('id_periodo');
        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);
        $subtemas =PlanTemario::temas($temario->id_materia);
        $planEncabezado = PlanEncabezado::firstOrCreate([
            'id_carrera' => session('id_carrera'),
            'id_periodo' => session('id_periodo'),
            'id_temario' => $id_temario,
            'grupo' => $grupo,
            'id_personal' =>  session('id_docente')
        ]);
        $vista_docente = GnralMaterias::vista_docente(session('id_docente'), session('id_periodo'));
        $unidades = PlanUnidade::where('id_temario', $id_temario)
            ->get();
        $id_materia = $temario->id_materia;
        $plan_encabezado = $planEncabezado->id_encabezado;

        $unidades->map(function ($unidad) use ($id_temario, $grupo, $plan_encabezado) {
            $unidad->load('controlAdmin');
            $sesiones = PlanSecuenciaDidactica::select(
                'plan_secuencia_didacticas.fecha_sesion',
                'plan_subtemas.descripcion as subtema_descripcion',
                'plan_estrategias.estrategias',
                'plan_productos.descripcion as producto_descripcion',
                'plan_secuencia_didacticas.horas_teoria',
                'plan_secuencia_didacticas.horas_practica',
                'plan_secuencia_didacticas.id_secuencia'
            )
                ->join('plan_encabezado', 'plan_secuencia_didacticas.id_encabezado', '=', 'plan_encabezado.id_encabezado')
                ->join('plan_temarios', 'plan_encabezado.id_temario', '=', 'plan_temarios.id_temario')
                ->join('plan_sub_sesion', 'plan_sub_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
                ->join('plan_subtemas', 'plan_sub_sesion.id_subtema', '=', 'plan_subtemas.id_subtema')
                ->join('plan_estra_sesion', 'plan_estra_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
                ->join('plan_estrategias', 'plan_estra_sesion.id_estrategia', '=', 'plan_estrategias.id_estrategia')
                ->join('plan_prod_sesion', 'plan_prod_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
                ->join('plan_productos', 'plan_prod_sesion.id_productos', '=', 'plan_productos.id_producto')
                ->join('gnral_materias', 'plan_temarios.id_materia', '=', 'gnral_materias.id_materia')
                ->join('plan_unidades', 'plan_unidades.id_unidad', '=', 'plan_subtemas.id_unidad')
                ->where('plan_encabezado.id_encabezado', $plan_encabezado)
                ->where('plan_subtemas.id_unidad', $unidad->id_unidad)
                ->get();

            // Sumar horas teóricas y prácticas por unidad
            $total_teoria = $sesiones->sum('horas_teoria');
            $total_practica = $sesiones->sum('horas_practica');

            // Agregar las horas al objeto unidad
            $unidad->total_teoria = $total_teoria;
            $unidad->total_practica = $total_practica;

            $unidad->sesiones = $sesiones;
            $unidad->fecha_evaluacion = $unidad->controlAdmin->fecha_evaluacion ?? null;
            return $unidad;
        });


        //arriba ok

        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'),  session('id_docente'), $grupo);
        $fechas_para_planear = Planeacion::fechas_no_laborales( session('id_docente'), session('id_periodo'), session('id_periodo_carrera'),$grupo,$temario->id_materia);
        $sesion = Planeacion::actividades_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $planEncabezado = PlanEncabezado::where(['id_personal'=>  session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo])->get();
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);
        $factores = Plan_factores::select("id_factor","desc_factor")->get()->pluck("desc_factor","id_factor");
        $ejes = plan_ejes::all();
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
                if($s->horas_practica) {
                    $total_p += $s->horas_practica;
                }
                if($s->horas_teoria) {
                    $total_t += $s->horas_teoria;
                }
            }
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
        /*foreach ($fechas_sesion as $key => $fecha ) {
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
        }*/


        $grupo = substr($grupo,2,1);

        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();


        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $indice = PlanIndices::where('id_temario', $id_temario)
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
                    ->where('v.estado_validacion', 8); // Excluir Duales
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


        $registros = plan_sistema_evaluacion::where('id_encabezado', $id_temario)->get();

        return view('planeaciones.vista_docente.modal_planear', compact(
            'datos_materia_docente', 'vista_docente', 'datos_mat',
            'planEncabezado', 'sesion', 'fechas_para_planear', 'fechas_sesion',
            'productos_sesion', 'subtemas_sesion', 'estrategias_sesion', 'contenido',
            'fecha_eva', 'pp', 'subtemas', 'result', 'ejes', 'factores', 'id_temario','grupo','descripcion'
            ,'descripciondiagnostico','registros','unidades','indice'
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

    public function guardarIndice($id_temario, $grupo)
    {
        // Validar el campo requerido
        request()->validate([
            'desc_indice' => 'required|string'
        ]);

        // Crear una nueva instancia del modelo y guardar los datos
        $indice = new PlanIndices();
        $indice->id_temario = $id_temario;
        $indice->grupo = $grupo;
        $indice->desc_indice = request('desc_indice');
        $indice->save();

        // Redirigir con mensaje de éxito
        return redirect()->back()->with('success', 'Índice de aprovechamiento guardado con éxito.');
    }

    public function editarIndice($id_temario, $grupo)
    {
        // Consultar el índice basado en temario y grupo
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Retornar la vista para editar el índice
        return view('vista_docente.modal_editar_indice', compact('indice', 'id_temario', 'grupo'));
    }
    public function actualizarIndiceAprovechamiento(Request $request, $id_temario, $grupo)
    {
        // Validar el campo desc_indice
        $request->validate([
            'desc_indice' => 'required|string|max:1000',
        ]);

        // Buscar el índice usando id_temario y grupo
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Verificar si el índice existe
        if ($indice) {
            // Actualizar la descripción del índice
            $indice->desc_indice = $request->input('desc_indice');
            $indice->save();

            // Redirigir con un mensaje de éxito
            return redirect()->back()->with('success', 'Índice de aprovechamiento actualizado con éxito.');
        }

        // Si no se encuentra el índice, redirigir con un mensaje de error
        return redirect()->back()->with('error', 'Índice no encontrado.');
    }
    public function eliminarIndice($id_temario, $grupo)
    {
        // Buscar el índice usando id_temario y grupo
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Verificar si el índice existe
        if ($indice) {
            // Eliminar el índice
            $indice->delete();

            // Redirigir con un mensaje de éxito
            return redirect()->back()->with('success', 'Índice de aprovechamiento eliminado correctamente.');
        }

        // Si no se encuentra el índice, redirigir con un mensaje de error
        return redirect()->back()->with('error', 'Índice no encontrado.');
    }



    public function guardarDescripcionDiagnostico(Request $request, $id_temario, $grupo)
    {
        $request->validate([
            'descripcion'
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
            'descripcion'
        ]);

        $descripcion = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $descripcion->descripcion = $request->input('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción actualizada con éxito');
    }
    public function eliminarDescripcion($id_temario, $grupo)
    {
        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($descripcion) {
            $descripcion->delete();
        }

        return redirect()->back()->with('success', 'Descripción eliminada con éxito.');
    }
    public function eliminarDescripcionDiagnostico($id_temario, $grupo)
    {
        // Buscar la descripción diagnóstica basada en id_temario y grupo
        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        // Verificar si la descripción existe
        if ($descripciondiagnostico) {
            // Eliminar la descripción
            $descripciondiagnostico->delete();

            // Redirigir con un mensaje de éxito
            return redirect()->back()->with('success', 'Descripción diagnóstica eliminada correctamente.');
        }

        // Si no se encuentra la descripción, redirigir con un mensaje de error
        return redirect()->back()->with('error', 'Descripción diagnóstica no encontrada.');
    }





}
