<?php

namespace App\Models;

use App\Models\general\GnralCarrera;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralReticula extends Model
{
    use HasFactory;
    use HasFactory;

    protected $table = 'gnral_reticulas';
    protected $primaryKey = 'id_reticula';
    protected $fillable = ['clave', 'id_carrera'];
    public function carrera()
    {
        return $this->belongsTo(GnralCarreras::class, 'id_carrera', 'id_carrera');
    }


}

