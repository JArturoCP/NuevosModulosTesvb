<?php

namespace App\Http\Controllers;

use App\Models\GnralMaterias;
use App\Models\Planeacion;
use App\Models\PlanEncabezado;
use Illuminate\Http\Request;

class VistaDocenteController extends Controller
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

    public function index()
    {
        $vista_docente = GnralMaterias::vista_docente($this->id_docente, $this->id_periodo);
        $materias_carrera = GnralMaterias::materias_carrera($this->id_docente, $this->id_periodo);
        return view('vista_docente.index', compact('vista_docente', 'materias_carrera'));
    }

    protected function Listarcarrera($id_carrera)
    {

        $vista_docente = GnralMaterias::vista_docente($this->id_docente, $this->id_periodo);
        $materias_docente = GnralMaterias::materias_docente($this->id_docente, $this->id_periodo);
        $materias = PlanEncabezado::materias_docente($id_carrera);
        $materiasGrup = $materias->groupBy('descripcion');
        return view("vista_docente.planear", compact("vista_docente", "materias", "materias_docente"));
    }

    public function datos_matDoc($id_temario)
    {
        $vista_docente = GnralMaterias::vista_docente($this->id_docente, $this->id_periodo);
        $datos_materia_docente = Planeacion::datos_mat_docente($id_temario, $this->id_periodo, $this->id_carrera, $this->id_docente);
        $fechas_no_laborales = Planeacion::fechas_no_laborales($this->id_docente, $this->id_periodo, $this->id_periodo_carrera);
        return view("vista_docente.modal_planear", compact("datos_materia_docente", "fechas_no_laborales", "vista_docente"));

    }
}
