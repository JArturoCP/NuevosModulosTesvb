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
        // Obtener las materias agrupadas
        $materias = PlanEncabezado::materias_reticula2($id_reticula);
        //dd($materias);

        // Filtrar las materias donde 'id_estado' sea igual a 1
        $materiasConEstado = $materias->map(function ($grupo) {
            return $grupo->filter(function ($materia) {
                return $materia->id_estado === 1;
            });
        })->filter(function ($grupo) {
            return $grupo->isNotEmpty();
        });
        //dd($materiasConEstado);

        return view("planeaciones.reticulas.materiasgrupo", compact("materias", "materiasConEstado"));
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
