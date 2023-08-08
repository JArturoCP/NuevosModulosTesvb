<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\investigacion\InvInvestigador;

class GnralPeriodo extends Model
{
    use HasFactory;
    protected $table="gnral_periodos";
    protected $primaryKey="id_periodo";

    public function investigadores()
    {
        return $this->hasMany(InvInvestigador::class, 'id_periodo');
    }

    public function carreras()
    {
        return $this->belongsToMany(GnralCarrera::class, 'gnral_periodo_carreras', 'id_periodo', 'id_carrera');
    }
}
