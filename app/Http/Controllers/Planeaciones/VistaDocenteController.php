<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\GnralMaterias;
use App\Models\GnralPeriodoCarreras;
use App\Models\plandiscapacidad_descripciones;
use App\Models\Planeaciones\DiscapacidadDescripcion;
use App\Models\Planeaciones\Plan_ejes;
use App\Models\Planeaciones\Plan_factores;
use App\Models\Planeaciones\Plan_Pase_Cal;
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
use App\Models\Planeaciones\Archivo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class VistaDocenteController extends Controller
{
    public function index(Request $request)
    {
        $vista_docente = GnralMaterias::vista_docente( session('id_docente'),session('id_periodo'));
        $materias_carrera = GnralMaterias::materias_carrera( session('id_docente'), session('id_periodo'));
        //dd($materias_carrera->all());
        $id_temario = session('id_temario');
        $grupo = session('grupo');
        $id_periodo = session('id_periodo');
        $id_materia = session('id_materia');
        $archivo = Archivo::where('id_temario', $id_temario)->where('grupo', $grupo)->first();
        return view('planeaciones.vista_docente.index', compact('vista_docente', 'materias_carrera','archivo'));
    }

    protected function Listarcarrera(Request $request, $id_carrera)
    {
        $id_docente = session('id_docente');
        $id_periodo = session('id_periodo');

        $id_periodo_carrera = GnralPeriodoCarreras::where('id_periodo', $id_periodo)
            ->where('id_carrera', $id_carrera)
            ->value('id_periodo_carrera');

        session([
            "id_periodo_carrera" => $id_periodo_carrera,
            "id_carrera" => $id_carrera
        ]);

        $vista_docente = GnralMaterias::vista_docente($id_docente, $id_periodo);

        $materias_docente = GnralMaterias::materias_docente(
            $id_docente,
            $id_periodo,
            $id_carrera
        );

        $materias = PlanEncabezado::materias_docente($id_carrera);

        return view("planeaciones.vista_docente.planear", compact(
            "vista_docente",
            "materias",
            "materias_docente",
            "id_carrera"
        ));
    }


    public function datos_matDoc(Request $request, $id_temario, $grupo)
    {
        $periodo = session('id_periodo');
        $idCarrera = session('id_carrera');
        $idDocente = session('id_docente');
        $idPeriodoCarrera = session('id_periodo_carrera');

        /*
         * El grupo llega completo, por ejemplo 401.
         * Más abajo se usa el grupo corto, por ejemplo 1, para discapacidad,
         * diagnóstico, índices y estadísticas.
         */
        $grupoCompleto = $grupo;
        $grupoCorto = substr($grupoCompleto, 2, 1);

        $temario = PlanTemario::findOrFail($id_temario);
        $datos_mat = PlanTemario::datos_m($temario->id_materia);
        $subtemas = PlanTemario::temas($temario->id_materia);

        $archivo = Archivo::where('id_temario', $id_temario)
            ->where('grupo', $grupoCompleto)
            ->first();

        /*
         * Encabezado principal de la planeación.
         */
        $planEncabezadoModel = PlanEncabezado::firstOrCreate([
            'id_carrera' => $idCarrera,
            'id_periodo' => $periodo,
            'id_temario' => $id_temario,
            'grupo' => $grupoCompleto,
            'id_personal' => $idDocente
        ]);

        $plan_encabezado = $planEncabezadoModel->id_encabezado;

        /*
         * Se conserva como colección porque el Blade usa:
         * $planEncabezado[0]->id_encabezado
         */
        $planEncabezado = collect([$planEncabezadoModel]);

        $vista_docente = GnralMaterias::vista_docente($idDocente, $periodo);

        /*
         * Consulta principal optimizada.
         * Aquí ya vienen las sesiones por unidad.
         */
        $unidades = Planeacion::getUnidadesWithSesiones(
            $id_temario,
            $grupoCompleto,
            $plan_encabezado
        );

        $idsUnidades = $unidades->pluck('id_unidad')->values();

        /*
         * Criterios de evaluación en una sola consulta.
         */
        $criteriosEvaluacionPlano = plan_sistema_evaluacion::query()
            ->from('plan_sistema_evaluacion as se')
            ->join('plan_factores as pf', 'pf.id_factor', '=', 'se.id_factor')
            ->join('plan_ejes as pe', 'pe.id', '=', 'pf.id_eje')
            ->where('se.id_encabezado', $plan_encabezado)
            ->whereIn('se.id_unidad', $idsUnidades)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('plan_prod_sesion as pps')
                    ->whereColumn('pps.id_productos', 'se.id_factor')
                    ->whereNotNull('pps.id_productos');
            })
            ->select(
                'se.id_unidad',
                'pf.id_eje',
                'pf.id_factor',
                'pf.desc_factor',
                'se.ponderacion'
            )
            ->distinct()
            ->get();

        $criteriosPorUnidadEje = $criteriosEvaluacionPlano->groupBy(function ($item) {
            return $item->id_unidad . '_' . $item->id_eje;
        });

        $totalesCriteriosPorUnidad = $criteriosEvaluacionPlano
            ->groupBy('id_unidad')
            ->map(function ($items) {
                return $items->sum('ponderacion');
            });

        /*
         * Totales de horas por unidad desde la colección ya cargada.
         */
        $horas_por_unidad = [];

        foreach ($unidades as $unidad) {
            $total_teoria = 0;
            $total_practica = 0;

            foreach (($unidad->sesiones ?? collect()) as $sesionUnidad) {
                $total_teoria += $sesionUnidad->horas_teoria ?? 0;
                $total_practica += $sesionUnidad->horas_practica ?? 0;
            }

            $horas_por_unidad[$unidad->id_unidad] = [
                'nombre_unidad' => $unidad->nombre,
                'total_teoria' => $total_teoria,
                'total_practica' => $total_practica
            ];
        }

        /*
         * Se construye una colección plana de sesiones.
         * Esto evita volver a consultar:
         * actividades_sesion()
         * productos_sesion()
         * subtemas_sesion()
         * estrategias_sesion()
         * fechas_sesion()
         */
        $sesionesPlano = collect();

        foreach ($unidades as $unidad) {
            foreach (($unidad->sesiones ?? collect()) as $sesionUnidad) {
                $sesionesPlano->push((object) [
                    'id_secuencia' => $sesionUnidad->id_secuencia,
                    'id_unidad' => $unidad->id_unidad,
                    'unidad' => $unidad->numero,
                    'competencia' => $unidad->competencia ?? null,
                    'fecha_sesion' => $sesionUnidad->fecha_sesion,
                    'fecha' => $sesionUnidad->fecha_sesion,
                    'horas_practica' => $sesionUnidad->horas_practica,
                    'horas_teoria' => $sesionUnidad->horas_teoria,
                    'subtema' => $sesionUnidad->subtema_descripcion,
                    'producto' => $sesionUnidad->producto_descripcion,
                    'estrategias' => $sesionUnidad->estrategias,
                ]);
            }
        }

        $sesion = $sesionesPlano
            ->map(function ($item) {
                return (object) [
                    'fecha' => $item->fecha_sesion,
                    'unidad' => $item->unidad,
                    'horas_practica' => $item->horas_practica,
                    'horas_teoria' => $item->horas_teoria,
                ];
            })
            ->unique(function ($item) {
                return $item->fecha . '|' . $item->unidad . '|' . $item->horas_practica . '|' . $item->horas_teoria;
            })
            ->values()
            ->groupBy('unidad');

        $fechas_sesion = $sesionesPlano
            ->map(function ($item) {
                return (object) [
                    'fecha_sesion' => $item->fecha_sesion,
                    'unidad' => $item->unidad,
                    'id_secuencia' => $item->id_secuencia,
                ];
            })
            ->unique(function ($item) {
                return $item->fecha_sesion . '|' . $item->unidad . '|' . $item->id_secuencia;
            })
            ->sortBy('fecha_sesion')
            ->values()
            ->groupBy('unidad');

        $subtemas_sesion = $sesionesPlano
            ->map(function ($item) {
                return (object) [
                    'id_secuencia' => $item->id_secuencia,
                    'competencia' => $item->competencia,
                    'subtema' => $item->subtema,
                    'unidad' => $item->unidad,
                    'fecha_sesion' => $item->fecha_sesion,
                ];
            })
            ->unique(function ($item) {
                return $item->id_secuencia . '|' . $item->subtema . '|' . $item->unidad;
            })
            ->sortBy('fecha_sesion')
            ->values()
            ->groupBy('unidad');

        $productos_sesion = $sesionesPlano
            ->map(function ($item) {
                return (object) [
                    'id_secuencia' => $item->id_secuencia,
                    'producto' => $item->producto,
                    'fecha_sesion' => $item->fecha_sesion,
                    'unidad' => $item->unidad,
                ];
            })
            ->unique(function ($item) {
                return $item->id_secuencia . '|' . $item->producto . '|' . $item->unidad;
            })
            ->sortBy('fecha_sesion')
            ->values()
            ->groupBy('unidad');

        $estrategias_sesion = $sesionesPlano
            ->map(function ($item) {
                return (object) [
                    'id_secuencia' => $item->id_secuencia,
                    'unidad' => $item->unidad,
                    'estrategias' => $item->estrategias,
                    'fecha_sesion' => $item->fecha_sesion,
                ];
            })
            ->unique(function ($item) {
                return $item->id_secuencia . '|' . $item->estrategias . '|' . $item->unidad;
            })
            ->values()
            ->groupBy('unidad');

        $datos_materia_docente = Planeacion::datos_mat_docente(
            $id_temario,
            $periodo,
            $idCarrera,
            $idDocente,
            $grupoCompleto
        );

        $fechas_para_planear = Planeacion::fechas_no_laborales(
            $idDocente,
            $periodo,
            $idPeriodoCarrera,
            $grupoCompleto,
            $temario->id_materia
        );

        $contenido = Planeacion::contenidoTabla($id_temario, $grupoCompleto);

        $factores = Plan_factores::select("id_factor", "desc_factor")
            ->get()
            ->pluck("desc_factor", "id_factor");

        $ejes = plan_ejes::all();

        $fecha_eva = Planeacion::fechas_eva($id_temario, $grupoCompleto);
        $pp = Planeacion::proyectoPractica($id_temario, $grupoCompleto);

        /*
         * Formato de fechas de evaluación.
         */
        foreach ($fecha_eva as $fecha) {
            foreach ($fecha as $f) {
                $f->fecha_evaluacion = Carbon::createFromFormat('Y-m-d', $f->fecha_evaluacion)->format('d-m-Y');
                $f->fecha_revision = Carbon::createFromFormat('Y-m-d', $f->fecha_revision)->format('d-m-Y');
                $f->fecha_entrega = Carbon::createFromFormat('Y-m-d', $f->fecha_entrega)->format('d-m-Y');
            }
        }

        /*
         * Formato de fechas de sesión para variables usadas por modales.
         */
        foreach ($fechas_sesion as $fecha) {
            foreach ($fecha as $f) {
                $f->fecha_sesion = Carbon::createFromFormat('Y-m-d', $f->fecha_sesion)->format('d-m-Y');
            }
        }

        /*
         * A partir de aquí se conserva la lógica original:
         * discapacidad, diagnóstico, índices y estadísticas usan grupo corto.
         */
        $grupo = $grupoCorto;

        $descripcion = DiscapacidadDescripcion::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $descripciondiagnostico = PlanResDiagnostico::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $indice = PlanIndices::where('id_temario', $id_temario)
            ->where('grupo', $grupo)
            ->first();

        $result = Planeacion::obtenerEstadisticas($periodo, $temario, $grupo);

        /*
         * Corrección: antes se consultaba id_encabezado = $id_temario.
         * Debe ser el id_encabezado real de la planeación.
         */
        $registros = plan_sistema_evaluacion::where('id_encabezado', $plan_encabezado)->get();

        return view('planeaciones.vista_docente.modal_planear', compact(
            'datos_materia_docente',
            'vista_docente',
            'datos_mat',
            'planEncabezado',
            'sesion',
            'fechas_para_planear',
            'fechas_sesion',
            'productos_sesion',
            'subtemas_sesion',
            'estrategias_sesion',
            'contenido',
            'fecha_eva',
            'pp',
            'subtemas',
            'result',
            'ejes',
            'factores',
            'id_temario',
            'grupo',
            'descripcion',
            'descripciondiagnostico',
            'registros',
            'unidades',
            'indice',
            'horas_por_unidad',
            'archivo',
            'criteriosPorUnidadEje',
            'totalesCriteriosPorUnidad'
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

}
