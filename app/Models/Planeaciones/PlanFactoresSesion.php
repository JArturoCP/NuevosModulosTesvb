<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanFactoresSesion extends Model
{
    use HasFactory;
    protected $fillable = ['id_factor', 'id_unidad'];
    protected $primaryKey = 'id_factor_sesion';
    protected $table = 'plan_factores_sesion';
}
