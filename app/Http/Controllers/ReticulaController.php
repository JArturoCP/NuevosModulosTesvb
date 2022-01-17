<?php

namespace App\Http\Controllers;

use App\Models\GnralReticula;
use App\Models\PlanEncabezado;
use App\Models\PlanTemario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReticulaController extends Controller
{
    public function __construct(Request $request)
    {
        $this->id_docente = session("id_docente");
        $this->id_periodo = session("id_periodo");
        $this->id_carrera = session("id_carrera");
        $this->id_periodo_carrera = session("id_periodo_carrera");
    }

    public function index()
    {
        $gnral_reticulas = GnralReticula::all()->where('id_carrera', $this->id_carrera);
        return view('reticulas.index', compact('gnral_reticulas'));
    }

    protected function getMaterias($id_reticula)
    {

        $materias = PlanEncabezado::materias_sem($id_reticula);
        $materias = $materias->groupBy('descripcion');
        return view("reticulas.mostrar_materias", compact("materias"));
    }

    public function show()
    {


    }

}
