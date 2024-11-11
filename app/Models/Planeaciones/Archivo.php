<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;
use App\Models\Planeaciones\PlanTemario;


class Archivo extends Model
{
    use HasFactory;

    protected $table = 'plan_archivos';
    protected $fillable = ['id_temario', 'grupo', 'archivo'];

    public function temario()
    {
        return $this->belongsTo(PlanTemario::class, 'id_temario');
    }
}

