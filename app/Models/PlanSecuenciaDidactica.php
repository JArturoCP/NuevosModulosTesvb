<?php

namespace App\Models;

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
}
