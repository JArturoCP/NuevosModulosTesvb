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

    public  function  getEjes()
    {
        return $this->hasOne(gnral_ejes::class,'id','id_eje');
    }
    public function getFactores()
    {
        return $this->hasMany(gnral_factores::class,'id_eje','id')->select("id_factor","desc_factor")->get()->pluck("desc_factor","id_factor");
    }
}

