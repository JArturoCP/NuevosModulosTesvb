<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvInforme extends Model
{
    use HasFactory;
    protected $primaryKey = "id_informe";
    protected $fillable = ['fecha_inicio','fecha_fin','descripcion'];

    public function actividades(){
        return $this->hasMany(InvActividad::class, 'id_informe');
    }

    public function informesProtocolos(){
        return $this->hasMany(InvInformesprot::class, 'id_informe');
    }
    
}
