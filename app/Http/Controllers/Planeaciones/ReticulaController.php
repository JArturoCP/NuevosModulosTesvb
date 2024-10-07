<?php
namespace App\Http\Controllers\Planeaciones;
use App\Http\Controllers\Controller;
use App\Models\GnralReticula;
use App\Models\Planeaciones\PlanEncabezado;
use Illuminate\Http\Request;

class ReticulaController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Planeacion Ver Reticulas|Planeacion Crear Reticulas|Planeacion Editar Reticulas|Planeacion Borrar Reticulas', ['only' => ['index']]);
        $this->middleware('permission:Planeacion Crear Reticulas', ['only' => ['create', 'store']]);
        $this->middleware('permission:Planeacion Editar Reticulas', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Planeacion Borrar Reticulas', ['only' => ['destroy']]);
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
}
