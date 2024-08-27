<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanSesion extends Model
{
    use HasFactory;

    protected $fillable = ['numero_sesion', 'id_secuencia', 'fecha_laboral'];
    protected $primaryKey = 'id_tema-sesion';
    protected $table = 'plan_sesion';
}
