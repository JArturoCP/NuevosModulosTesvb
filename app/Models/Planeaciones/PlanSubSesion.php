<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanSubSesion extends Model
{

    use HasFactory;
    protected $fillable = ['id_secuencia', 'id_subtema'];
    protected $primaryKey = 'id_subtema_sesion';
    protected $table = 'plan_sub_sesion';
}
