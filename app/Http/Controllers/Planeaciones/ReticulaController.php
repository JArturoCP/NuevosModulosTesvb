<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\general\GnralCarrera;
use App\Models\GnralCarreras;
use App\Models\GnralMaterias;
use App\Models\GnralReticula;
use App\Models\Pdf;
use App\Models\Planeaciones\PlanEncabezado;
use Illuminate\Http\Request;
use App\Models\GnralPeriodo;
use App\Models\Planeaciones\PlanPdfValidacion;
use Illuminate\Support\Facades\Auth;

class ReticulaController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Planeacion Ver Reticula|Planeacion Crear Reticula|Planeacion Editar Reticula|Planeacion Borrar Reticula', ['only' => ['index']]);
        $this->middleware('permission:Planeacion Crear Reticula', ['only' => ['create', 'store']]);
        $this->middleware('permission:Planeacion Editar Reticula', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Planeacion Borrar Reticula', ['only' => ['destroy']]);
    }

    public function create()
    {

    }

    public function index(Request $request)
    {
        $gnral_reticulas = GnralReticula::all()->where('id_carrera', session('id_carrera'));
        return view('planeaciones.reticulas.index', compact('gnral_reticulas'));
    }

    public function indexaprobar(Request $request)
    {
        $gnral_reticulas = GnralReticula::all()->where('id_carrera', session('id_carrera'));
        return view('planeaciones.reticulas.materiasxreticula', compact('gnral_reticulas'));
    }
    protected function getMaterias(Request $request, $id_reticula)
    {
        $materias = PlanEncabezado::materias_sem($id_reticula);
        $materias = $materias->groupBy('descripcion');


        return view("planeaciones.reticulas.mostrar_materias", compact("materias"));
    }

    protected function getMateriasG(Request $request, $id_reticula)
    {
        $materias = PlanEncabezado::materias_reticula2($id_reticula);

        /*
         * Mostrar planeaciones enviadas, aceptadas, en corrección o rechazadas.
         * Antes solo se mostraban id_estado = 1.
         */
        $materiasConEstado = $materias->map(function ($grupo) {
            return $grupo->filter(function ($materia) {
                return in_array((int) $materia->id_estado, [1, 2, 3, 4]);
            });
        })->filter(function ($grupo) {
            return $grupo->isNotEmpty();
        });

        /*
         * Periodo actual para mostrarlo debajo del docente/usuario.
         */
        $periodoActual = GnralPeriodo::where('id_periodo', session('id_periodo'))->first();

        /*
         * Encabezados visibles para cargar el historial.
         */
        $materiasAplanadas = $materiasConEstado->flatten(1);

        $idsEncabezado = $materiasAplanadas->map(function ($materia) {
            return $materia->id_plan_encabezado
                ?? $materia->id_encabezado
                ?? null;
        })->filter()->unique()->values();

        $historialValidaciones = PlanPdfValidacion::with('usuario')
            ->whereIn('id_plan_encabezado', $idsEncabezado)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('id_plan_encabezado');

        return view("planeaciones.reticulas.materiasgrupo", compact(
            "materias",
            "materiasConEstado",
            "periodoActual",
            "historialValidaciones"
        ));
    }
    public function cambiarEstadoPlaneacion(Request $request, $id_plan_encabezado)
    {
        $validated = $request->validate([
            'estado' => 'required|in:2,3,4',
            'comentarios' => 'nullable|string|max:2000',
        ]);

        $estadoNuevo = (int) $request->estado;
        $comentario = trim((string) $request->comentarios);

        /*
         * Si la planeación va a corrección o rechazo, el comentario es obligatorio.
         */
        if (in_array($estadoNuevo, [3, 4]) && $comentario === '') {
            return redirect()->back()
                ->with('error', 'Debes escribir comentarios cuando la planeación está en corrección o rechazada.');
        }

        $pdf = Pdf::where('id_plan_encabezado', $id_plan_encabezado)->first();

        if (!$pdf) {
            return redirect()->back()
                ->with('error', 'No se encontró la planeación enviada.');
        }

        $estadoAnterior = (int) $pdf->id_estado;

        /*
         * Estado actual de la planeación.
         */
        $pdf->id_estado = $estadoNuevo;

        /*
         * Se conserva el último comentario en pdfs.comentario
         * para compatibilidad con lo que ya existe.
         */
        if ($comentario !== '') {
            $pdf->comentario = $comentario;
        }

        $pdf->save();

        /*
         * Historial de movimientos.
         */
        PlanPdfValidacion::create([
            'pdf_id' => $pdf->getKey(),
            'id_plan_encabezado' => $pdf->id_plan_encabezado,
            'id_materia' => $pdf->id_materia,
            'grupo' => $pdf->id_grupo,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $estadoNuevo,
            'comentario' => $comentario !== '' ? $comentario : null,
            'id_usuario' => Auth::id(),
        ]);

        if ($estadoNuevo === 2) {
            return redirect()->back()
                ->with('success', 'Planeación aceptada correctamente.');
        }

        if ($estadoNuevo === 3) {
            return redirect()->back()
                ->with('success', 'Planeación enviada a corrección correctamente.');
        }

        return redirect()->back()
            ->with('success', 'Planeación rechazada correctamente.');
    }

    public function actualizarEstadoEnv($id_materia, $grupo, $estado, Request $request)
    {
        //dd($id_materia, $grupo, $estado, $request->all());

        $pdf = Pdf::where('id_materia', $id_materia)
            ->where('id_grupo', $grupo)
            ->first();

        if ($pdf) {
            $pdf->id_estado = $estado;
            if ($request->has('comentarios')) {
                $pdf->comentario = $request->comentarios;  // Actualizar los comentarios
            }
            $pdf->save();
            return redirect()->back()->with('success', 'Planeación Aceptada correctamente.');
        }
        return redirect()->back()->with('error', 'No se pudo encontrar el archivo PDF.');
    }


    public function verComentarios($id_materia, $grupo)
    {
        $pdf = Pdf::where('id_materia', $id_materia)
            ->where('id_grupo', $grupo)
            ->first();
        if ($pdf) {
            return response()->json([
                'comentarios' => $pdf->comentario // Suponiendo que el campo de comentarios se llama 'comentarios'
            ]);
        } else {
            return response()->json([
                'comentarios' => 'No hay comentarios disponibles para esta materia.'
            ]);
        }
    }





    public function actualizarEstado($id_materia, $grupo, $estado, Request $request)
    {
        // Validar los datos recibidos
        $validated = $request->validate([
            'comentarios' => 'required|string|max:500',
        ]);

        // Buscar el PDF correspondiente
        $pdf = Pdf::where('id_materia', $id_materia)
            ->where('id_grupo', $grupo)
            ->first();

        if ($pdf) {
            // Actualizar el estado y los comentarios
            $pdf->id_estado = $estado;  // Estado 3 significa "en corrección"
            $pdf->comentario = $request->comentarios;  // Actualizar los comentarios

            // Guardar los cambios en la base de datos
            $pdf->save();

            // Redirigir con un mensaje de éxito
            return redirect()->back()->with('success', 'Correcciones enviadas correctamente.');
        }

        // Si no se encuentra el PDF, redirigir con un error
        return redirect()->back()->with('error', 'No se pudo encontrar el archivo PDF.');
    }


    public function show()
    {

    }

//reticulas Admin
    public function indexAdmin(Request $request)
    {
        $carreras = GnralCarrera::whereNotIn('nombre', [
            'DEPARTAMENTO DE ACTIVIDADES CULTURALES Y DEPORTIVAS',
            'INGLES',
            'DEPARTAMENTO DE VINCULACIÓN'
        ])
            ->orderByRaw("
        CASE
            WHEN nombre LIKE 'INGENIERÍA%' THEN 1
            WHEN nombre LIKE 'LICENCIATURA%' THEN 2
            ELSE 3
        END
    ")
            ->orderBy('nombre')
            ->get();

        return view('planeaciones.Vista_administrador.reticulasrevision', compact('carreras'));
    }



    public function getreticulas(Request $request)
    {
        $gnral_reticulasALL = GnralReticula::all();
        return view('planeaciones.Vista_administrador.reticulasxcarrera', compact('gnral_reticulasALL'));
    }

    public function getReticulasByCarrera($id)
    {
        $carrera = GnralCarreras::with('reticulas')->findOrFail($id);

        return view('planeaciones.Vista_administrador.reticulasxcarrera', [
            'carrera' => $carrera,
            'reticulas' => $carrera->reticulas,
        ]);
    }

    public function getMateriasPorReticula($id_reticula)
    {
        $materias = $this->materias_sem($id_reticula);
        $materiasAgrupadas = $materias->groupBy('descripcion');

        return view('planeaciones.Vista_administrador.materiasxreticula', compact('materiasAgrupadas'));
    }

    protected function materias_sem($id_reticula)
    {
        $datos = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->where("gnral_reticulas.id_reticula", $id_reticula)
            ->select("gnral_semestres.id_semestre", "gnral_semestres.descripcion", "gnral_materias.id_materia",
                "gnral_materias.nombre")
            ->orderBy("gnral_semestres.id_semestre", "asc")
            ->get();

        return $datos;
    }




}
