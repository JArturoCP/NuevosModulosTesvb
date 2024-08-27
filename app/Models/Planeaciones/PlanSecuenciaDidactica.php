<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class   PlanSecuenciaDidactica extends Model
{
    use HasFactory;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_encabezado', 'horas_teoria', 'horas_practica', 'fecha_sesion', 'numero_sesion'];
    protected $primaryKey = 'id_secuencia';
    protected $table = 'plan_secuencia_didacticas';

    public $incrementing = false;

    public function estrategiasSesion()
    {
        return $this->hasMany(PlanEstraSesion::class, 'id_secuencia', 'id_secuencia');
    }

    public function encabezado()
    {
        return $this->belongsTo(PlanEncabezado::class, 'id_encabezado');
    }

    public function estrategias()
    {
        return $this->hasMany(PlanEstrategia::class, 'id_tema_sesion', 'id_secuencia');
    }

    public function productos()
    {
        return $this->hasMany(PlanProducto::class, 'id_producto', 'id_secuencia');
    }


}
