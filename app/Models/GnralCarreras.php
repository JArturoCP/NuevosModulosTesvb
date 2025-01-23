<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralCarreras extends Model
{
    use HasFactory;

    protected $table = 'gnral_carreras';
    protected $primaryKey = 'id_carrera';
    protected $fillable = ['nombre', 'siglas', 'color', 'codigo_carrera'];

    public function reticulas()
    {
        return $this->hasMany(GnralReticula::class, 'id_carrera', 'id_carrera');
    }


}
