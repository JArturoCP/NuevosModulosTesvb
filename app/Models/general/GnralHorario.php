<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralHorario extends Model
{
    use HasFactory;
    protected $table="gnral_horarios";
    protected $primaryKey="id_horario_profesor";

    public function personal(){
        return $this->belongsTo(GnralPersonal::class, 'id_personal');
    }

    public function periodoCarrera(){
        return $this->belongsTo(GnralPeriodoCarrera::class, 'id_periodo_carrera');
    }
}
