<?php

namespace App\Models;

use DB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralMaterias extends Model
{
    use HasFactory;

    protected $table = 'gnral_materias';
    protected $primaryKey = 'id_materia';
    protected $fillable = ['nombre', 'clave', 'hrs_practicas', 'hrs_teoria',
        'id_reticula', 'id_semestre', 'creditos', 'unidades', 'especial'];

    public static function vista_docente($id_docente, $id_periodo)
    {
        $Vista_docente = GnralHorarios::join("gnral_personales", "gnral_horarios.id_personal", "gnral_personales.id_personal")
            ->join("gnral_periodo_carreras", "gnral_horarios.id_periodo_carrera", "gnral_periodo_carreras.id_periodo_carrera")
            ->join("gnral_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->select("gnral_personales.nombre", "gnral_carreras.nombre as carrera", "gnral_periodos.periodo", "gnral_carreras.id_carrera")
            ->get();
        return $Vista_docente;

    }

    public static function vista_docentes($id_docente, $id_periodo)
    {
        return GnralHorarios::join("gnral_personales", "gnral_horarios.id_personal", "gnral_personales.id_personal")
            ->join("gnral_periodo_carreras", "gnral_horarios.id_periodo_carrera", "gnral_periodo_carreras.id_periodo_carrera")
            ->join("gnral_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->select("gnral_personales.nombre", "gnral_carreras.nombre as carrera", "gnral_periodos.periodo", "gnral_carreras.id_carrera")
            ->first(); // Cambia get() por first()
    }


    public static function materias_carrera($id_docente, $id_periodo)
    {
        return GnralHorarios::join("gnral_personales", "gnral_horarios.id_personal", "gnral_personales.id_personal")
            ->join("gnral_periodo_carreras", "gnral_horarios.id_periodo_carrera", "gnral_periodo_carreras.id_periodo_carrera")
            ->join("gnral_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->select("gnral_carreras.nombre as carrera", "gnral_carreras.id_carrera")
            ->get()->map(function ($carrera) {
                $materias_docente = GnralCarreras::join("gnral_periodo_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
                    ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
                    ->join("gnral_horarios", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
                    ->join("gnral_horas_profesores", "gnral_horas_profesores.id_horario_profesor", "gnral_horarios.id_horario_profesor")
                    ->join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
                    ->join("gnral_materias", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
                    ->join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
                    ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
                    ->select("gnral_materias.id_materia", "gnral_horarios.id_personal", "gnral_materias.nombre as materia", DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo) as grupo'), "gnral_periodos.id_periodo", "plan_temarios.id_temario", "gnral_carreras.id_carrera")
                    ->where("gnral_horarios.id_personal", $carrera->id_docente)
                    ->where("gnral_periodos.id_periodo", $carrera->id_periodo)
                    ->where("gnral_carreras.id_carrera", $carrera->id_carrera)
                    ->get();
                return [$carrera, "materias" => $materias_docente];
            });
    }



    public static function materias_docente($id_docente, $id_periodo,$id_carrera)
    {
        //dd($id_docente."-".$id_periodo."-".$id_carrera);
        $materias_docente = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
           ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
           ->select("gnral_horarios.id_personal", "gnral_materias.nombre as materia", DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo) as grupo'),"gnral_reticulas.clave","gnral_periodo_carreras.id_periodo", "plan_temarios.id_temario",'gnral_materias.id_materia')
            ->where("gnral_horarios.id_personal", $id_docente)
           ->where("gnral_periodo_carreras.id_carrera",$id_carrera)
           ->where("gnral_periodo_carreras.id_periodo", $id_periodo)
            ->where("gnral_reticulas.id_carrera",$id_carrera)
            ->get();
            //dd($materias_docente);
        return $materias_docente;

    }

    public static function materias_carreraadmin($id_periodo)
    {
        $carreras = GnralCarreras::join("gnral_periodo_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->whereNotIn("gnral_carreras.nombre", [
                "DEPARTAMENTO DE VINCULACIÓN",
                "DEPARTAMENTO DE ACTIVIDADES CULTURALES Y DEPORTIVAS"
            ])
            ->select("gnral_carreras.id_carrera", "gnral_carreras.nombre as carrera")
            ->distinct()
            ->get();

        $materias = GnralMaterias::join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_horas_profesores.id_materia_perfil", "gnral_materias_perfiles.id_materia_perfil")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_horarios.id_periodo_carrera", "gnral_periodo_carreras.id_periodo_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->join("gnral_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->whereNotIn("gnral_carreras.nombre", [
                "DEPARTAMENTO DE VINCULACIÓN",
                "DEPARTAMENTO DE ACTIVIDADES CULTURALES Y DEPORTIVAS"
            ])
            ->select(
                "gnral_carreras.id_carrera",
                "gnral_materias.id_materia",
                "gnral_materias.nombre as materia",
                DB::raw('CONCAT(gnral_materias.id_semestre, "0", gnral_horas_profesores.grupo) as grupo'),
                "plan_temarios.id_temario"
            )
            ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->get();
        return $carreras->map(function ($carrera) use ($materias) {
            $materias_filtradas = $materias->where('id_carrera', $carrera->id_carrera);
            return [
                "carrera" => $carrera,
                "materias" => $materias_filtradas
            ];
        });
    }


    public static function materias_admin($id_periodo, $id_carrera)
    {
        $materias_admin = GnralMaterias::join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
            ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->select(
                "gnral_materias.nombre as materia",
                DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo) as grupo'),
                DB::raw('CAST(SUBSTRING(CONCAT(gnral_materias.id_semestre,"0",gnral_horas_profesores.grupo), 1, 3) AS UNSIGNED) as grupo_orden'), // Extraer el número de grupo
                "gnral_reticulas.clave",
                "gnral_periodo_carreras.id_periodo",
                "plan_temarios.id_temario",
                "gnral_materias.id_materia"
            )
            ->where("gnral_periodo_carreras.id_carrera", $id_carrera)
            ->where("gnral_periodo_carreras.id_periodo", $id_periodo)
            ->where("gnral_reticulas.id_carrera", $id_carrera)
            ->orderBy('grupo_orden') // Ordenar por el número del grupo
            ->get();

        return $materias_admin;
    }


    public function pdfs()
    {
        return $this->hasMany(Pdf::class, 'id_materia');
    }


    public static function materiasxreticulaall($id_periodo)
    {
        return GnralCarreras::join("gnral_periodo_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
            ->join("gnral_materias", "gnral_periodo_carreras.id_carrera", "gnral_materias.id_carrera")
            ->join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
            ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
            ->select(
                "gnral_carreras.nombre as carrera",
                "gnral_carreras.id_carrera",
                "gnral_reticulas.nombre as reticula",
                "gnral_reticulas.id_reticula",
                DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_materias.grupo) as grupo'),
                "gnral_materias.id_materia",
                "plan_temarios.id_temario"
            )
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->groupBy("gnral_carreras.id_carrera", "gnral_reticulas.id_reticula", "gnral_materias.id_materia", "plan_temarios.id_temario")
            ->get()
            ->map(function ($materia) {
                $materias_docente = GnralCarreras::join("gnral_periodo_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
                    ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo")
                    ->join("gnral_materias", "gnral_periodo_carreras.id_carrera", "gnral_materias.id_carrera")
                    ->join("gnral_reticulas", "gnral_materias.id_reticula", "gnral_reticulas.id_reticula")
                    ->join("plan_temarios", "gnral_materias.id_materia", "plan_temarios.id_materia")
                    ->select(
                        "gnral_materias.id_materia",
                        "gnral_materias.nombre as materia",
                        DB::raw('CONCAT(gnral_materias.id_semestre,"0",gnral_materias.grupo) as grupo'),
                        "plan_temarios.id_temario"
                    )
                    ->where("gnral_periodos.id_periodo", $materia->id_periodo)
                    ->where("gnral_carreras.id_carrera", $materia->id_carrera)
                    ->where("gnral_reticulas.id_reticula", $materia->id_reticula)
                    ->get();
                return [$materia, "materias" => $materias_docente];
            });
    }



}
