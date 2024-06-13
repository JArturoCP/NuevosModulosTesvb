<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscapacidadDescripcion extends Model
{
    use HasFactory;

    protected $fillable = ['id_temario', 'descripcion'];

    public function planTemario()
    {
        return $this->belongsTo(PlanTemario::class, 'id_temario');
    }
}

