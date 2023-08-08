<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralPeriodoCarreras extends Model
{
    use HasFactory;

    protected $table = 'gnral_periodo_carreras';
    protected $primaryKey = 'id_periodo_carrera';
    protected $fillable = ['id_carrera','id_periodo'];
}
