<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\general\User;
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
        return $this->hasMany(GnralHorario::class, 'id_personal');
    }

    /**
     * Funcion que regresa horario segun eñ periodo en curso.
     */
    public function horarioActual(){

        return $this->horarios()->whereHas('periodoCarrera.periodo', function($query){
            $query->where('fecha_inicio', '<=', date("Y-m-d"))->where('fecha_termino', '>=', date("Y-m-d"));
        })->first();

    }
}
