<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanProyectoPractica extends Model
{
    use HasFactory;
    protected $fillable = ['id_unidad','grupo', 'ponderacion'];
    protected $primaryKey = 'id_plan_proyecto_practica';
    protected $table = 'plan_proyecto_practicas';
}
