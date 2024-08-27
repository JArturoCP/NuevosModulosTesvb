<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan_ejes extends Model
{
    use HasFactory;

    static $rules = [
        'descripcion' => 'required',
    ];


    protected $fillable = ['id', 'descripcion'];
    protected $primaryKey = 'id';
    public $incrementing = false;

    public function getFactores()
    {
        return $this->hasMany(plan_factores::class,'id_eje','id')->select("id_factor","desc_factor")->get()->pluck("desc_factor","id_factor");
    }

    public function getFactoresEjes($unidad,$eje,$ecabezado)
    {
        return plan_sistema_evaluacion::getFactoresPonderacion($unidad,$eje,$ecabezado);
    }

}
