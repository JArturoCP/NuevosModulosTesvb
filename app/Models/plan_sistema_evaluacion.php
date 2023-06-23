<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class plan_sistema_evaluacion extends Model
{
    use HasFactory;
    protected $fillable = [ 'id_unidad', 'grupo', 'id_factor', 'ponderacion', 'id_eje'];
    protected $primaryKey ='id_sistema_evaluacion';
    protected $table = 'plan_sistema_evaluacion';

    public function getFactores()
    {
        return $this->hasMany(gnral_factores::class,'id_factor','id_factor');
    }
    public function getEjes()
    {
        return $this->hasOne(gnral_ejes::class,'id_eje','id');
    }
}

