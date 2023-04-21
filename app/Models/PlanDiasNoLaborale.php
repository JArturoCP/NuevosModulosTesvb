<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GnralPeriodo;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class PlanDiasNoLaborale extends Model
{
    use HasFactory;

    static $rules = [

        'fecha' => 'required',
        'id_periodo' => 'id_periodo'

    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_fecha', 'fecha', 'id_periodo'];
    protected $primaryKey = 'id_fecha';

    public $incrementing = false;

    protected function getAll()
    {

        return $this::join("gnral_periodos", "gnral_periodos.id_periodo", "plan_dias_no_laborales.id_periodo")->paginate();
    }

    protected function fechas_no_laborales()
    {
        $startDate = Carbon::createFromFormat('d-m-y', '01-03-2023');
        $endDate = Carbon::createFromFormat('d-m-Y', '31-08-2023');
        $noLaborables = collect(PlanDiasNoLaborale::where("id_periodo", 27)
            ->select("fecha")
            ->get()->pluck("fecha"));  ///revisar
        $diasClase = collect(GnralMaterias::join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("hrs_rhps", "hrs_rhps.id_hrs_profesor", "gnral_horas_profesores.id_hrs_profesor")
            ->join("hrs_semanas", "hrs_semanas.id_semana", "hrs_rhps.id_semana")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
            ->where("gnral_horarios.id_personal", 5)
            ->where("gnral_materias.id_materia", 1772)
            ->where("gnral_periodo_carreras.id_periodo", 27)
            ->where("gnral_horas_profesores.grupo", 1)
            ->where("gnral_periodo_carreras.id_periodo_carrera", 275)
            ->groupBy("dia")
            ->select("hrs_semanas.dia")
            ->get()->pluck("dia"));
        $days = collect([]);
        $dateRange = CarbonPeriod::create($startDate, $endDate)->forEach(function (Carbon $date) use ($days, $diasClase, $noLaborables) {
            // echo $date->toDateString();
            if (!$date->isWeekend() && $diasClase->contains($date->locale('es_ES')->dayName) && !$noLaborables->contains($date->toDateString()))
                $days->push(Carbon::createFromFormat('Y-m-d', $date->toDateString())->format('d-m-Y'));
        });
        return $days;
    }
}
