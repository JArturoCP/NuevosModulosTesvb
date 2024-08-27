<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEstraSesion extends Model
{
    use HasFactory;
    protected $fillable = ['id_secuencia', 'id_estrategia'];
    protected $primaryKey = 'id_estra_sesion';
    protected $table = 'plan_estra_sesion';

    public function estrategia()
    {
        return $this->belongsTo(PlanEstrategia::class, 'id_estrategia');
    }

    public function secuenciaDidactica()
    {
        return $this->belongsTo(PlanSecuenciaDidactica::class, 'id_secuencia');
    }
}
