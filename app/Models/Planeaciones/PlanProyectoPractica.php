<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanProyectoPractica extends Model
{
    use HasFactory;
    protected $fillable = ['id_unidad','grupo', 'Descripcion_p','id_encabezado'];
    protected $primaryKey = 'id_plan_proyecto_practica';
    protected $table = 'plan_proyecto_practicas';
}
