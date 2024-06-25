<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GnralReticula;
use App\Models\PlanEncabezado;
use App\Models\PlanTemario;
use App\Models\PlanUnidade;
use App\Models\User;
use Illuminate\Http\Request;
class ReticulaController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Ver-Planeacion-Retícula|crear-Planeacion-Retícula|Editar-Planeacion-Retícula|Borrar-Planeacion-Retícula',['only' => ['index']]);
        $this->middleware('permission:Crear-Planeacion-Retícula', ['only' => ['create','store']]);
        $this->middleware('permission:Editar-Planeacion-Retícula', ['only' => ['edit','update']]);
        $this->middleware('permission:Borrar-Planeacion-Retícula', ['only' => ['destroy']]);
    }
    public function create(){
    }

    public function index(Request $request)
    {
        $gnral_reticulas = GnralReticula::all()->where('id_carrera', session('id_carrera'));
        return view('reticulas.index', compact('gnral_reticulas'));


    }

    protected function getMaterias(Request $request, $id_reticula)
    {
        $materias = PlanEncabezado::materias_sem($id_reticula);

        $materias = $materias->groupBy('descripcion');


        return view("reticulas.mostrar_materias", compact("materias"));
    }
    public function show()
    {
    }
}
