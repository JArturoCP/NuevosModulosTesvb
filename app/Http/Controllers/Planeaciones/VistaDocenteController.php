<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\GnralCarreras;
use App\Models\GnralMaterias;
use App\Models\GnralPeriodoCarreras;
use App\Models\Pdf;
use App\Models\plandiscapacidad_descripciones;
use App\Models\Planeaciones\DiscapacidadDescripcion;
use App\Models\Planeaciones\Plan_ejes;
use App\Models\Planeaciones\Plan_factores;
use App\Models\Planeaciones\Plan_Pase_Cal;
use App\Models\Planeaciones\plan_sistema_evaluacion;
use App\Models\Planeaciones\PlanControlAdmin;
use App\Models\Planeaciones\Planeacion;
use App\Models\Planeaciones\PlanEncabezado;
use App\Models\Planeaciones\PlanEstrategia;
use App\Models\Planeaciones\PlanProyectoPractica;
use App\Models\Planeaciones\PlanResDiagnostico;
use App\Models\Planeaciones\PlanSecuenciaDidactica;
use App\Models\Planeaciones\PlanSubtema;
use App\Models\Planeaciones\PlanEventos;
use App\Models\Planeaciones\PlanTemario;
use App\Models\Planeaciones\PlanUnidade;
use App\Models\Planeaciones\PlanIndices;
use App\Models\Planeaciones\Archivo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Planeaciones\PlanPdfValidacion;


class VistaDocenteController extends Controller
{
    public function index(Request $request)
    {
        // dd(session('id_periodo'));
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'),session('id_periodo'));
        //dd($vista_docente);
        $materias_carrera = GnralMaterias::materias_carrera( session('id_docente'), session('id_periodo'));
        // dd($materias_carrera);
        $id_temario = session('id_temario');
        $grupo = session('grupo');
        $id_periodo = session('id_periodo');
        $id_materia = session('id_materia');
        $archivo = Archivo::where('id_temario', $id_temario)->where('grupo', $grupo)->first();

        return view('planeaciones.vista_docente.index', compact('vista_docente', 'materias_carrera','archivo'));
    }

    protected function Listarcarrera(Request $request, $id_carrera)
    {
        $id_periodo_carrera = GnralPeriodoCarreras::where([
            ['id_periodo', session('id_periodo')],
            ['id_carrera', $id_carrera]
        ])->first();

        session(["id_periodo_carrera" => $id_periodo_carrera->id_periodo_carrera]);
        session(["id_carrera" => $id_carrera]);

        $encabezado = PlanEncabezado::where('id_carrera', $id_carrera)->get();

        $vista_docente = GnralMaterias::vista_docente(
            session('id_docente'),
            session('id_periodo')
        );

        $materias_docente = GnralMaterias::materias_docente(
            session('id_docente'),
            session('id_periodo'),
            $id_carrera
        );

        $planEncabezado = PlanEncabezado::where([
            'id_personal' => session('id_docente'),
            'id_periodo' => session('id_periodo')
        ])->get();

        /*
         * Materias agrupadas por semestre.
         */
        $materias = PlanEncabezado::materias_docente($id_carrera);
        $materiasGrup = $materias->groupBy('descripcion');

        /*
         * 1. Agregar id_encabezado a cada materia del docente.
         */
        $materias_docente->map(function ($materia) {
            $id_carrera = GnralCarreras::join('gnral_reticulas', 'gnral_carreras.id_carrera', '=', 'gnral_reticulas.id_carrera')
                ->join('gnral_materias', 'gnral_reticulas.id_reticula', '=', 'gnral_materias.id_reticula')
                ->where('gnral_materias.id_materia', $materia->id_materia)
                ->select('gnral_carreras.id_carrera')
                ->first();

            $id_encabezado = PlanEncabezado::where('id_carrera', $id_carrera->id_carrera)
                ->where('id_periodo', $materia->id_periodo)
                ->where('id_temario', $materia->id_temario)
                ->where('grupo', (int) $materia->grupo)
                ->where('id_personal', $materia->id_personal)
                ->first();

            $materia['id_encabezado'] = $id_encabezado ? $id_encabezado->id_encabezado : 0;

            return $materia;
        });

        /*
         * 2. Obtener los encabezados de las materias visibles.
         */
        $idsEncabezado = $materias_docente
            ->pluck('id_encabezado')
            ->filter()
            ->unique()
            ->values();

        /*
         * 3. Obtener PDFs enviados por encabezado.
         * Aquí está el estado actual: enviada, aceptada, corrección o rechazada.
         */
        $pdfsPorEncabezado = Pdf::whereIn('id_plan_encabezado', $idsEncabezado)
            ->get()
            ->keyBy('id_plan_encabezado');

        /*
         * 4. Obtener historial de validaciones/comentarios.
         */
        $historialValidaciones = PlanPdfValidacion::with('usuario')
            ->whereIn('id_plan_encabezado', $idsEncabezado)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('id_plan_encabezado');

        /*
         * 5. Agregar estado, comentario actual y último comentario a cada materia.
         */
        $materias_docente->map(function ($materia) use ($pdfsPorEncabezado, $historialValidaciones) {
            $idEncabezado = (int) ($materia->id_encabezado ?? 0);

            $pdf = $pdfsPorEncabezado->get($idEncabezado);

            /*
             * 0 = No enviada
             * 1 = Enviada / pendiente
             * 2 = Aceptada
             * 3 = En corrección
             * 4 = Rechazada
             */
            $materia['id_estado'] = $pdf ? (int) $pdf->id_estado : 0;
            $materia['comentario'] = $pdf ? $pdf->comentario : null;

            $historial = $historialValidaciones->get($idEncabezado, collect());
            $ultimoMovimiento = $historial->first();

            $materia['ultimo_comentario'] = $ultimoMovimiento ? $ultimoMovimiento->comentario : null;
            $materia['fecha_ultimo_comentario'] = $ultimoMovimiento ? $ultimoMovimiento->created_at : null;

            return $materia;
        });

        return view("planeaciones.vista_docente.planear", compact(
            "vista_docente",
            "materias",
            "materias_docente",
            "id_carrera",
            "historialValidaciones"
        ));
    }


    public function datos_matDoc($id_temario, $grupo, $id_encabezado)
    {
        //dd($id_encabezado);
        $periodo = session('id_periodo');
        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);

        $primerElemento = $datos_mat->first();

        $id_materia = $primerElemento ? $primerElemento->id_materia : null;
        $nombre_materia = $primerElemento ? $primerElemento->nombre : null;

        $subtemas = PlanTemario::temas($temario->id_materia);

        $archivo = Archivo::where('id_temario', $id_temario)->where('grupo', $grupo)->first();

        $planEncabezado = PlanEncabezado::firstOrCreate([
            'id_carrera' => session('id_carrera'),
            'id_periodo' => session('id_periodo'),
            'id_temario' => $id_temario,
            'grupo' => $grupo,
            'id_personal' => session('id_docente')
        ]);
        if($id_encabezado==0)
            $id_encabezado=$planEncabezado->id_encabezado;

        // dd($planEncabezado);

        $grupoE = $planEncabezado->grupo;

        $pdf = Pdf::where('id_materia', $id_materia)
            ->where('id_grupo', $grupoE)
            ->where('id_plan_encabezado', $id_encabezado)
            ->first();

        /*
         * Estado actual de la planeación:
         * 0 = No enviada
         * 1 = Enviada / pendiente
         * 2 = Aceptada
         * 3 = En corrección
         * 4 = Rechazada
         */
        $estado_pdf = $pdf ? (int) $pdf->id_estado : 0;

        $puedeEnviarPlaneacion = $estado_pdf !== 2;
        $puedeImprimirPlaneacion = $estado_pdf === 2;

        $estadoPlaneacionTexto = [
            0 => 'No enviada',
            1 => 'Enviada / pendiente',
            2 => 'Aceptada',
            3 => 'En corrección',
            4 => 'Rechazada',
        ][$estado_pdf] ?? 'Sin estado';

        // Obtener vista docente
        $vista_docente = GnralMaterias::vista_docente(session('id_docente'), session('id_periodo'));

        $unidades = PlanUnidade::where('id_temario', $id_temario)->get();
        $id_materia = $temario->id_materia;
        $plan_encabezado = $planEncabezado->id_encabezado;
        $unidades = Planeacion::getUnidadesWithSesiones($id_temario, $grupo, $plan_encabezado);



        $horas_por_unidad = [];
        foreach ($unidades as $unidad) {
            $total_teoria = 0;
            $total_practica = 0;

            foreach ($unidad->sesiones as $sesion) {
                if (isset($sesion->horas_teoria)) {
                    $total_teoria += $sesion->horas_teoria;
                }
                if (isset($sesion->horas_practica)) {
                    $total_practica += $sesion->horas_practica;
                }
            }

            $horas_por_unidad[$unidad->id_unidad] = [
                'nombre_unidad' => $unidad->nombre,
                'total_teoria' => $total_teoria,
                'total_practica' => $total_practica
            ];
        }


        $horasPorUnidad = PlanSecuenciaDidactica::query()
            ->join('plan_encabezado as pe', 'plan_secuencia_didacticas.id_encabezado', '=', 'pe.id_encabezado')
            ->join('plan_temarios as pt', 'pe.id_temario', '=', 'pt.id_temario')
            ->join('gnral_materias as gm', 'pt.id_materia', '=', 'gm.id_materia')
            ->leftJoin('plan_unidades as pu', 'plan_secuencia_didacticas.id_unidad', '=', 'pu.id_unidad')
            ->where('pe.id_periodo', session('id_periodo'))
            ->where('pe.id_encabezado', $id_encabezado)
            ->selectRaw('
        pu.id_unidad,
        gm.nombre AS materia,
        pu.nombre AS unidad,
        SUM(plan_secuencia_didacticas.horas_teoria) AS total_teoria,
        SUM(plan_secuencia_didacticas.horas_practica) AS total_practica
    ')
            ->groupBy('gm.id_materia', 'pu.id_unidad', 'gm.nombre', 'pu.nombre')
            ->orderBy('gm.nombre')
            ->orderBy('pu.numero')
            ->get()
            ->map(function ($item) {
                return [
                    'id_unidad' => $item->id_unidad,
                    'materia' => $item->materia,
                    'unidad' => $item->unidad,
                    'total_teoria' => $item->total_teoria,
                    'total_practica' => $item->total_practica,
                ];
            });
        //dd($horas_por_unidad, $horasPorUnidad);

        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, session('id_periodo'), session('id_carrera'), session('id_docente'), $grupo);
        $fechas_para_planear = Planeacion::fechas_no_laborales(session('id_docente'), session('id_periodo'), session('id_periodo_carrera'), $grupo, $temario->id_materia);
        $sesion = Planeacion::actividades_sesion($id_temario, session('id_periodo'), session('id_carrera'), $grupo);
        $fechasOcupadasIncompletas = Planeacion::fechasOcupadasIncompletas($id_encabezado);
        $planEncabezado = PlanEncabezado::where(['id_personal'=> session('id_docente'), 'id_periodo' => session('id_periodo'), 'id_temario' => $temario->id_temario, 'grupo'=>$grupo,'id_encabezado'=>$id_encabezado])->get();
        $contenido = Planeacion::contenidoTabla($id_temario, $grupo);

        $factores = Plan_factores::select("id_factor","desc_factor")->get()->pluck("desc_factor","id_factor");
        $ejes = plan_ejes::all();

        //dd($plan_encabezado);
        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupo, $id_encabezado);
        //dd($fecha_eva);
        $pp = Planeacion::proyectoPractica($id_temario, $grupo, $id_encabezado);
        //dd($pp);
        $productos_sesion = Planeacion::productos_sesion($id_temario, $periodo, session('id_carrera'), $grupo);
        $subtemas_sesion = Planeacion::subtemas_sesion($id_temario, $periodo, session('id_carrera'), $grupo);
        $eventos_sesion = Planeacion::eventos_sesion($id_temario, $periodo, session('id_carrera'), $grupo);
        $estrategias_sesion = Planeacion::estrategias_sesion($id_temario, $periodo, session('id_carrera'), $grupo);
        $fechas_sesion = Planeacion::fechas_sesion($id_temario, $periodo, session('id_carrera'), $grupo);

        //dd($fechas_sesion);

        // Formato de fechas de evaluación
        foreach ($fecha_eva as $key => $f) {
            $f['fecha_evaluacion'] = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
            $f['fecha_revision'] = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
            $f['fecha_entrega'] = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');
        }

        foreach ($fechas_sesion as $key => $fecha) {
            foreach ($fecha as $key => $f) {
                $f['fecha_sesion'] = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
            }
        }

        $grupo = substr($grupo, 2, 1);
        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)->where('grupo', $grupo)->first();
        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)->where('grupo', $grupo)->where('id_encabezado', $id_encabezado)->first();
        //dd($descripciondiagnostico);
        $indice = PlanIndices::where('id_temario', $id_temario)->where('grupo', $grupo)->first();

        $result = Planeacion::obtenerEstadisticas($periodo, $temario, $grupo);
        $registros = plan_sistema_evaluacion::where('id_encabezado', $id_temario)->get();
        //dd($productos_sesion);
        //dd($fecha_eva);

        //dd($unidades);
        //dd($planEncabezado);
        $datos_materia_docente[0]["id_encabezado"] = (int)$id_encabezado;

        //dd($unidades);

        return view('planeaciones.vista_docente.modal_planear', compact(
            'datos_materia_docente','grupoE','nombre_materia','id_materia','id_materia', 'vista_docente', 'datos_mat',
            'planEncabezado', 'sesion', 'fechas_para_planear', 'fechas_sesion', 'fechasOcupadasIncompletas',
            'productos_sesion', 'subtemas_sesion', 'eventos_sesion', 'estrategias_sesion', 'contenido',
            'fecha_eva', 'pp', 'subtemas', 'result', 'ejes', 'factores', 'id_temario', 'grupo', 'descripcion',
            'descripciondiagnostico','estado_pdf', 'horasPorUnidad','registros', 'unidades', 'indice', 'horas_por_unidad',
            'archivo','temario','id_encabezado',
            'puedeEnviarPlaneacion',
            'puedeImprimirPlaneacion',
            'estadoPlaneacionTexto'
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
        //dd($request->all(), $id_temario, $grupo);
        $request->validate([
            'descripcion' => 'required|string'
        ]);

        PlanResDiagnostico::create([
            'id_temario' => $id_temario,
            'grupo' => $grupo,
            'descripcion' => $request->descripcion,
            'id_encabezado' => $request->id_encabezado,
        ]);

        return redirect()->back()->with('success', 'Descripción guardada con éxito.');
    }

    public function actualizarDescripcionDiagnostico(Request $request, $id_temario, $grupo, $id_encabezado)
    {
        $request->validate([
            'descripcion' => 'required|string|max:1000',
        ]);

        $descripcion = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('id_encabezado', $id_encabezado)
            ->where('grupo', $grupo)
            ->first();

        $descripcion->descripcion = $request->input('descripcion');
        $descripcion->save();

        return redirect()->back()->with('success', 'Descripción actualizada con éxito');
    }


    /*public function eliminarSistemaEvaluacion(Request $request)
    {
        $id_unidad = $request->input('id_unidad');
        $id_encabezado = $request->input('id_encabezado');

        // Verificar si existe el registro antes de intentar eliminarlo
        $registros = Plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->get();

        if ($registros->isEmpty()) {
            return redirect()->back()->with('error', 'No se encontraron registros para eliminar.');
        }

        // Eliminar los registros encontrados
        Plan_sistema_evaluacion::where('id_unidad', $id_unidad)
            ->where('id_encabezado', $id_encabezado)
            ->delete();

        return redirect()->back()->with('success', 'Registros eliminados con éxito.');
    }*/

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

    public function guardarIndice($id_temario, $grupo)
    {
        request()->validate([
            'desc_indice' => 'required|string'
        ]);

        $indice = new PlanIndices();
        $indice->id_temario = $id_temario;
        $indice->grupo = $grupo;
        $indice->desc_indice = request('desc_indice');
        $indice->save();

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
        $request->validate([
            'desc_indice' => 'required|string|max:1000',
        ]);

        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($indice) {
            $indice->desc_indice = $request->input('desc_indice');
            $indice->save();

            return redirect()->back()->with('success', 'Índice de aprovechamiento actualizado con éxito.');
        }

        return redirect()->back()->with('error', 'Índice no encontrado.');
    }

    public function eliminarIndice($id_temario, $grupo)
    {
        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();
        if ($indice) {
            $indice->delete();
            return redirect()->back()->with('success', 'Índice de aprovechamiento eliminado correctamente.');
        }
        return redirect()->back()->with('error', 'Índice no encontrado.');
    }

    public function cargarPdf(Request $request, $id_temario, $grupo)
    {

        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:2048',
        ]);

        $archivo = new Archivo();
        $archivo->id_temario = $id_temario;
        $archivo->grupo = $grupo;
        $archivo->archivo = $request->file('pdf_file')->store('pdfs', 'public');

        if ($archivo->save()) {
            return redirect()->back()->with('success', 'PDF cargado con éxito.');
        } else {
            return redirect()->back()->with('error', 'Error al cargar el PDF.');
        }
    }

    public function verPdf($id_temario, $grupo)
    {
        $archivo = Archivo::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($archivo) {
            return response()->file(storage_path('app/public/' . $archivo->archivo));
        } else {
            return redirect()->back()->with('error', 'No se encontró el PDF.');
        }
    }

    public function editarPdf(Request $request, $id_temario, $grupo)
    {
        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:2048',
        ]);

        $archivo = Archivo::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($archivo) {
            $archivo->archivo = $request->file('pdf_file')->store('pdfs', 'public');
            if ($archivo->save()) {
                return redirect()->back()->with('success', 'PDF editado con éxito.');
            } else {
                return redirect()->back()->with('error', 'Error al editar el PDF.');
            }
        } else {
            return redirect()->back()->with('error', 'No se encontró el PDF.');
        }
    }

    public function borrarPdf($id_temario, $grupo)
    {
        $archivo = Archivo::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        if ($archivo) {
            if ($archivo->delete()) {
                return redirect()->back()->with('success', 'PDF eliminado con éxito.');
            } else {
                return redirect()->back()->with('error', 'Error al eliminar el PDF.');
            }
        } else {
            return redirect()->back()->with('error', 'No se encontró el PDF.');
        }
    }

    public function materias_carreraadmin($id_periodo)
    {
        $carrerasMaterias = GnralMaterias::materias_carreraadmin(session('id_periodo'));
        return view('planeaciones.Vista_administrador.carreras_materias', compact('carrerasMaterias'));

    }

    public function Lista_materiasadmin($id_carrera)
    {
        $materias_docenteA = GnralMaterias::materias_admin(session('id_periodo'), $id_carrera);
        $nombre_carrera = DB::table('gnral_carreras')
            ->where('id_carrera', $id_carrera)
            ->value('nombre');

        return view('planeaciones.Vista_administrador.listacarrerasadmin', compact('materias_docenteA', 'nombre_carrera'));
    }

    public function habilitarPlanearEva($id_control_admin)
    {
        //dd($id_control_admin);
        $plan_control_admin = PlanControlAdmin::find($id_control_admin);
        if($plan_control_admin){
            PlanControlAdmin::where('grupo', $plan_control_admin->grupo)
                ->where('fecha_evaluacion', $plan_control_admin->fecha_evaluacion)
                ->where('fecha_revision', $plan_control_admin->fecha_revision)
                ->where('fecha_entrega', $plan_control_admin->fecha_entrega)
                ->where('id_encabezado', $plan_control_admin->id_encabezado)
                ->update(['habilitado'=>1]);
            //$plan_control_admin->habilitado = 1;
            //$plan_control_admin->save();
        }
        return redirect()->back()->with('success', 'Ahora puedes planear en esas fechas en la siguiente unidad.');
    }
}
