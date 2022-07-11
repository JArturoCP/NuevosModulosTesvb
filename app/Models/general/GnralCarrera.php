<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\investigacion\InvLinea;

class GnralCarrera extends Model
{
    use HasFactory;
    Protected $table = 'gnral_carreras';
    Protected $primaryKey = 'id_carrera';

    public function lineas()
    {
        return $this->hasMany(Invlinea::class, 'id_carrera');
    }
}
