<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanResDiagnostico extends Model
{
    use HasFactory;

    protected $table = 'plan_res_diagnostico';

    protected $fillable = ['id_temario', 'grupo', 'descripcion','id_encabezado'];

    public function temario()
    {
        return $this->belongsTo(PlanTemario::class, 'id_temario');
    }
}
