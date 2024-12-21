<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanEventos extends Model
{
    use HasFactory;

    protected $fillable = ['id_evento','descripcion','id_unidad'];
    protected $primaryKey = 'id_evento';
    public $incrementing = false;

    protected function getAll()
    {
        return $this::join("plan_unidades", "plan_unidades.id_unidad", "plan_eventos.id_unidad")->paginate();
    }

    public function unidad()
    {
        return $this->belongsTo(PlanUnidade::class, 'id_unidad');
    }

}
