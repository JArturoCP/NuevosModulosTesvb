<?php
namespace App\Models;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
class Planeacion extends Model
{
    use HasFactory;
    protected function datos_mat_docente($id_temario, $id_periodo, $id_carrera, $id_docente)
    {
        $prueba = PlanEncabezado::where('id_temario', ($id_temario))->first();
        //  dd($id_temario);
        if ($prueba == null) {
            $prueba = PlanEncabezado::create([
                'id_encabezado' => 0,
                'id_carrera' => ($id_carrera),
                'id_periodo' => ($id_periodo),
                'id_temario' => ($id_temario),
                'grupo' => 1,
                'id_personal' => ($id_docente)
            ]);
        }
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
            ->where("plan_temarios.id_temario", $id_temario)
            ->where("gnral_periodos.id_periodo", $id_periodo)
            ->get();
        return $datos_materia_docente;
    }
    protected function fechas_no_laborales($id_docente, $id_periodo, $id_periodo_carrera)
    {
        $startDate = Carbon::createFromFormat('Y-m-d', '2021-09-01');
        $endDate = Carbon::createFromFormat('Y-m-d', '2022-01-14');
        //return $days;
        $noLaborables = collect(PlanDiasNoLaborale::where("id_periodo", $id_periodo)
            ->select("fecha")
            ->get()->pluck("fecha"));  ///revisar
        //return $noLaborables;
        $diasClase = collect(GnralMaterias::join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("hrs_rhps", "hrs_rhps.id_hrs_profesor", "gnral_horas_profesores.id_hrs_profesor")
            ->join("hrs_semanas", "hrs_semanas.id_semana", "hrs_rhps.id_semana")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_materias.id_materia", 1772)
            ->where("gnral_periodo_carreras.id_periodo", $id_periodo)
            ->where("gnral_horas_profesores.grupo", 1)
            ->where("gnral_periodo_carreras.id_periodo_carrera", $id_periodo_carrera)
            ->groupBy("dia")
            ->select("hrs_semanas.dia")
            ->get()->pluck("dia"));
        $days = collect([]);
        $dateRange = CarbonPeriod::create($startDate, $endDate)->forEach(function (Carbon $date) use ($days, $diasClase, $noLaborables) {
            // echo $date->toDateString();
            if (!$date->isWeekend() && $diasClase->contains($date->locale('es_ES')->dayName) && !$noLaborables->contains($date->toDateString()))
                $days->push($date->toDateString());
        });
        return $days;
    }
}
