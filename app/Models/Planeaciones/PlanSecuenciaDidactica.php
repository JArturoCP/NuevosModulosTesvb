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

    public function subtemas()
    {
        return $this->hasMany(PlanSubSesion::class, 'id_secuencia');
    }

    public function eventos()
    {
        return $this->hasMany(PlanEventosSesion::class, 'id_secuencia');
    }


    public function temario()
    {
        return $this->hasOneThrough(
            PlanTemario::class,
            PlanEncabezado::class,
            'id_encabezado', // Foreign key on Encabezado table
            'id_temario',    // Foreign key on PlanTemario table
            'id_encabezado', // Local key on PlanSecuenciaDidactica table
            'id_temario'     // Local key on Encabezado table
        );
    }

    // Define la relación con la unidad a través del temario
    public function unidad()
    {
        $this->hasOneThrough(
            PlanUnidade::class,
            PlanTemario::class,
            'id_temario',   // Foreign key on PlanTemario table
            'id_temario',   // Foreign key on PlanUnidad table
            'id_encabezado', // Local key on PlanSecuenciaDidactica table
            'id_temario'    // Local key on PlanTemario table
        );
    }

    // PlanSecuenciaDidactica.php
    public function estraSesions()
    {
        return $this->hasMany(PlanEstraSesion::class, 'id_secuencia');
    }

    public function unidadE()
    {
        return $this->belongsTo(PlanUnidade::class, 'id_unidad', 'id_unidad'); // Asegúrate de que estos nombres de columna sean correctos
    }
}
