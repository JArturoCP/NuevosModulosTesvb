<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\general\GnralCarrera;
use App\Models\general\GnralPeriodo;

class GnralPersonal extends Model
{
    use HasFactory;
    protected $table="gnral_personales";
    protected $primaryKey="id_personal";

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function horarios(){
        return $this->hasMany(GnralHorario::class, 'id_personal')
            ->join("gnral_horas_profesores","gnral_horas_profesores.id_horario_profesor","=","gnral_horarios.id_horario_profesor");
    }

    /**
     * Funcion que regresa horario segun el periodo en curso.
     */
    public function horarioActual(){
       return $this->horarios()->whereHas('periodoCarrera.periodo', function($query){
            $query->where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"));
<<<<<<< HEAD
        })->first();
=======
        })->select("gnral_horarios.id_horario_profesor","gnral_horarios.id_periodo_carrera" ,"gnral_horarios.id_personal")
            ->groupBy("gnral_horarios.id_horario_profesor","gnral_horarios.id_periodo_carrera" ,"gnral_horarios.id_personal")->first();

>>>>>>> 5a263f4ec6ee6df0bae84488bf4de8d5962efddc
    }

}
