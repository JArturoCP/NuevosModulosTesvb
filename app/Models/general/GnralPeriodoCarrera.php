<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralPeriodoCarrera extends Model
{
    use HasFactory;
    protected $table="gnral_periodo_carreras";
    protected $primaryKey = 'id_periodo_carrera';

    public function periodo()
    {
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }

    public function carrera()
    {
        return $this->belongsTo(GnralCarrera::class, 'id_carrera');
    }
}
