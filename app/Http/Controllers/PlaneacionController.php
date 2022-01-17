<?php

namespace App\Http\Controllers;

use App\Models\PlanDiasNoLaborale;
use App\Models\PlanTemario;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlaneacionController extends Controller
{
    protected $id_docente;
    protected $id_periodo;
    protected $id_carrera;
    protected $id_periodo_carrera;

    public function __construct(Request $request)
    {
        $this->id_docente = session("id_docente");
        $this->id_periodo = session("id_periodo");
        $this->id_carrera = session("id_carrera");
        $this->id_periodo_carrera = session("id_periodo_carrera");
    }
    protected function edit($id_materia)
    {
        $temas = PlanTemario::temas($id_materia);
        return redirect()->back()->with(['temas_doc' => true, "subtema" => $temas]);
    }
}
