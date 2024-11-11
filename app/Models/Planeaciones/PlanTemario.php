<?php

namespace App\Models\Planeaciones;

use App\Models\GnralMaterias;
use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class PlanTemario extends Model
{
    use HasFactory;

    static $rules = [

    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_temario', 'id_materia', 'grupo', 'competencia_d', 'enlace', 'fuentes_i'];
    protected $primaryKey = 'id_temario';
    public $incrementing = false;

    protected function getAll()
    {
        return $this::join("gnral_materias", "gnral_materias.id_materia", "plan_temarios.id_materia")->paginate();
    }

    protected function datos_m($id_materia)
    {
        $plantemarios = PlanTemario::where('id_materia', ($id_materia))->first();
        if ($plantemarios == null) {
            $plantemarios = PlanTemario::create([
                'id_materia' => ($id_materia)
            ]);
        }
        $datos_materia = PlanTemario::join("gnral_materias", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->where("gnral_materias.id_materia", $id_materia)
            ->select("plan_temarios.id_temario", "gnral_materias.nombre", "gnral_materias.unidades", "gnral_semestres.descripcion", "plan_temarios.competencia_d", "plan_temarios.enlace","plan_temarios.fuentes_i", "gnral_materias.id_materia")
            ->get();
        return $datos_materia;
    }





    protected function temas($id_materia)
    {

        return PlanTemario::join("gnral_materias", "plan_temarios.id_materia", "gnral_materias.id_materia")
            ->join("plan_unidades", "plan_temarios.id_temario", "plan_unidades.id_temario")
            ->where("gnral_materias.id_materia", $id_materia)
            ->select("plan_unidades.nombre", "plan_unidades.id_unidad", "plan_unidades.numero")
            ->get()->map(function ($unidad) {
                $subtemas = PlanSubtema::where("id_unidad", $unidad->id_unidad)
                    ->select("plan_subtemas.descripcion", "plan_subtemas.id_subtema")
                    ->get();
                return [$unidad, "unidades" => $subtemas];
            });
    }


    protected function temasPlaneacion($id_materia, $id_unidad)
    {
        return PlanTemario::join("gnral_materias", "plan_temarios.id_materia", "gnral_materias.id_materia")
            ->join("plan_unidades", "plan_temarios.id_temario", "plan_unidades.id_temario")
            ->where("gnral_materias.id_materia", $id_materia)
            ->where("plan_unidades.id_unidad", $id_unidad)
            ->select("plan_unidades.nombre", "plan_unidades.id_unidad", "plan_unidades.numero")
            ->get()->map(function ($unidad) {
                $subtemas = PlanSubtema::where("id_unidad", $unidad->id_unidad)
                    ->select("plan_subtemas.descripcion", "plan_subtemas.id_subtema")
                    ->get();
                return [$unidad, "unidades" => $subtemas];
            });
    }


    protected function datos_mat_docente($id_temario, $id_periodo, $grupo)
    {
        $datos_materia_docente = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
            ->join("gnral_periodos", "gnral_periodos.id_periodo", "gnral_periodo_carreras.id_periodo")
            ->join("gnral_carreras", "gnral_carreras.id_carrera", "gnral_periodo_carreras.id_carrera")
            ->join("gnral_semestres", "gnral_materias.id_semestre", "gnral_semestres.id_semestre")
            ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->select("gnral_horarios.id_personal", "gnral_materias.nombre as materia", "gnral_semestres.descripcion", DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo) as grupo'), "plan_temarios.competencia_d", "plan_temarios.fuentes_i", "plan_temarios.id_temario")
            //->where("gnral_horarios.id_personal",158)
            ->where("plan_temarios.id_temario", $id_temario)
            ->where(DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo'), $id_periodo)
            ->get();
        dd($datos_materia_docente);
        return $datos_materia_docente;
    }

    public function unidades()
    {
        return $this->hasMany(PlanUnidade::class, 'id_temario');
    }

    public function secuencias()
    {
        return $this->hasMany(PlanSecuenciaDidactica::class, 'id_temario', 'id_temario');
    }

    public function encabezado()
    {
        return $this->belongsTo(PlanEncabezado::class, 'id_temario');
    }

    public function obtenerPdfPorGrupoYMateria($grupo, $id_materia)
    {
        return PlanTemario::where('grupo', $grupo)
            ->where('id_materia', $id_materia)
            ->select('enlace')
            ->first();
    }

    public function productosSesion()
    {
        return $this->hasMany(PlanProdSesion::class, 'id_temario', 'id_temario');
    }

}
