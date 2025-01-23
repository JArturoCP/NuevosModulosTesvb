<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEventosSesion extends Model
{
    use HasFactory;

    protected $fillable = ['id_secuencia', 'id_evento','id_unidad'];
    protected $primaryKey = 'id_evento_sesion';
    protected $table = 'plan_eventos_sesion';

    public function unidad()
    {
        return $this->belongsTo(PlanUnidade::class, 'id_unidad');
    }
}
