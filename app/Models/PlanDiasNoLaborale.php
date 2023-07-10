<?php

namespace App\Models;

use App\Models\GnralPeriodo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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

    public function periodo()
    {
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }

    protected function fechas_no_laborales($id_docente, $id_periodo, $id_periodo_carrera,$grupo,$id_materia)
    {

        $grupo = substr($grupo,2,1);

        $periodo = GnralPeriodo::select('fecha_inicio', 'fecha_termino')->where('id_periodo', '=', session('id_periodo'))->first();
        $fechaInicioDB = $periodo->fecha_inicio;
        $fechaTerminoDB = $periodo->fecha_termino;

        $startDateFormatted = Carbon::createFromFormat('Y-m-d', $fechaInicioDB);
        $startDate = $startDateFormatted->format('d-m-Y');
        $endDateFormatted = Carbon::createFromFormat('Y-m-d', $fechaTerminoDB);
        $endDate = $endDateFormatted->format('d-m-Y');
        //dd($endDate);
        //$startDate = Carbon::createFromFormat('d-m-Y', '01-03-2023');
        //$endDate = Carbon::createFromFormat('d-m-Y', '30-08-2023');

        $noLaborables = collect(PlanDiasNoLaborale::where("id_periodo", $id_periodo)
            ->select("fecha")->get()->pluck("fecha"));

        $diasClase = collect(GnralMaterias::join("gnral_materias_perfiles", "gnral_materias_perfiles.id_materia", "gnral_materias.id_materia")
            ->join("gnral_horas_profesores", "gnral_materias_perfiles.id_materia_perfil", "gnral_horas_profesores.id_materia_perfil")
            ->join("hrs_rhps", "hrs_rhps.id_hrs_profesor", "gnral_horas_profesores.id_hrs_profesor")
            ->join("hrs_semanas", "hrs_semanas.id_semana", "hrs_rhps.id_semana")
            ->join("gnral_horarios", "gnral_horarios.id_horario_profesor", "gnral_horas_profesores.id_horario_profesor")
            ->join("gnral_periodo_carreras", "gnral_periodo_carreras.id_periodo_carrera", "gnral_horarios.id_periodo_carrera")
            ->where("gnral_horarios.id_personal", $id_docente)
            ->where("gnral_materias.id_materia", $id_materia)
            ->where("gnral_periodo_carreras.id_periodo", $id_periodo)//24
            ->where("gnral_horas_profesores.grupo", $grupo)
            ->where("gnral_periodo_carreras.id_periodo_carrera", $id_periodo_carrera)//275
            ->select("hrs_semanas.dia")
            ->groupBy("dia")
            ->get()->pluck("dia"));



        $days = collect([]);
        $dateRange = CarbonPeriod::create($startDate, $endDate)->forEach(function (Carbon $date) use ($days, $diasClase, $noLaborables) {
            if (!$date->isWeekend() && $diasClase->contains($date->locale('es_ES')->dayName) && !$noLaborables->contains($date->toDateString()))
                $days->push(Carbon::createFromFormat('Y-m-d', $date->toDateString())->format('d-m-Y'));
        });

        return $days;
    }
}
