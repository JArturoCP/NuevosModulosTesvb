<?php

namespace App\Models\general;

use App\Models\GnralCarreras;
use App\Models\GnralHorarios;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\general\GnralCarrera;
use App\Models\general\GnralPeriodo;
use DB;


class GnralPersonal extends Model
{
    use HasFactory;
    protected $table="gnral_personales";
    protected $primaryKey="id_personal";


    protected $id_periodo=0;
    public function __construct()
    {
        $this->id_periodo = session('id_periodo');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function horarios(){

        $datos= GnralHorarios::join("gnral_personales", "gnral_horarios.id_personal", "gnral_personales.id_personal")
            ->join("gnral_periodo_carreras", "gnral_horarios.id_periodo_carrera", "gnral_periodo_carreras.id_periodo_carrera")
            ->join("gnral_carreras", "gnral_periodo_carreras.id_carrera", "gnral_carreras.id_carrera")
            ->join("gnral_periodos", "gnral_periodo_carreras.id_periodo", "gnral_periodos.id_periodo", "gnral_horarios.id_horario_horarios_profesor")
            ->where("gnral_horarios.id_personal", $this->id_personal)
            ->where("gnral_periodos.id_periodo", $this->id_periodo)
            ->select("gnral_carreras.nombre as carrera", "gnral_carreras.id_carrera","gnral_horarios.id_horario_profesor")
            ->get()->map(function ($carrera) {
              //  dd($carrera);
                $total_horas = GnralHorarios::join("gnral_horas_profesores", "gnral_horas_profesores.id_horario_profesor", "gnral_horarios.id_horario_profesor")
                    ->join("hrs_rhps","hrs_rhps.id_hrs_profesor","gnral_horas_profesores.id_hrs_profesor")
                     ->where("gnral_horarios.id_horario_profesor", $carrera->id_horario_profesor)
                    ->count();
                $total_horas += GnralHorarios::join("hrs_extra_clase", "hrs_extra_clase.id_horario_profesor", "gnral_horarios.id_horario_profesor")
                    ->join("hrs_horario_extra_clase","hrs_horario_extra_clase.id_extra_clase","hrs_extra_clase.id_extra_clase")
                    ->where("gnral_horarios.id_horario_profesor", $carrera->id_horario_profesor)
                    ->count();
                $carrera["total_horas"]=$total_horas;
                return $carrera;
            });



        return $datos;
       // dd( $this->hasMany(GnralHorario::class, 'id_personal')->join("gnral_horas_profesores","gnral_horas_profesores.id_horario_profesor","=","gnral_horarios.id_horario_profesor"));
    }

    /**
     * Funcion que regresa horario segun el periodo en curso.
     */
    public function horarioActual(){
       //return
        $item=null;
        $max=0;
        foreach($this->horarios() as $horario)
        {
            if($horario->total_horas>$max)
            {
                $item=$horario;
                $max=$horario->total_horas;
            }
        }
         return  $item;

    }

}
