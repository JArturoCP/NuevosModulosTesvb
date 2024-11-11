<?php

namespace App\Models\Planeaciones;

use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan_factores extends Model
{
    use HasFactory;

    protected $table = 'plan_factores'; // Nombre de la tabla
    protected $primaryKey = 'id_factor'; // Clave primaria
    protected $fillable = ['id_factor', 'desc_factor', 'id_eje']; // Campos rellenables

    // Relación con PlanEjes
    public function eje()
    {
        return $this->belongsTo(Plan_ejes::class, 'id_eje');
    }

    // Relación con PlanProdSesion
    public function prodSesiones()
    {
        return $this->hasMany(PlanProdSesion::class, 'id_productos', 'id_factor'); // Relación a través de la columna id_productos
    }

    // Relación con PlanSistemaEvaluacion
    public function sistemaEvaluacion()
    {
        return $this->hasMany(PlanSistemaEvaluacion::class, 'id_factor');
    }

    // Método para obtener factores por eje
    public static function getFactoresByEje($id_eje)
    {
        return self::where('id_eje', $id_eje)->get();
    }
}
