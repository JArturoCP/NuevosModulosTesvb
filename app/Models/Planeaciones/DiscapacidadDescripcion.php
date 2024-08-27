<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscapacidadDescripcion extends Model
{
    use HasFactory;

    protected $table = 'plan_discapacidad_descripciones';

    protected $fillable = ['id_temario', 'grupo','descripcion'];

    public function planTemario()
    {
        return $this->belongsTo(PlanTemario::class, 'id_temario');
    }
}

