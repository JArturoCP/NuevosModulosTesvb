<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\general\GnralCarrera;
use App\Models\GnralCarreras;
use App\Models\GnralMaterias;
use App\Models\GnralReticula;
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

    protected function getMaterias(Request $request, $id_reticula)
    {
        $materias = PlanEncabezado::materias_sem($id_reticula);

        $materias = $materias->groupBy('descripcion');


        return view("planeaciones.reticulas.mostrar_materias", compact("materias"));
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
