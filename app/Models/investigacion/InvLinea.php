<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\general\GnralCarrera;

class InvLinea extends Model
{
    use HasFactory;
    protected $table="inv_lineas";
    protected $primaryKey = 'id_linea';
    protected $fillable = ['descripcion_l','id_carrera'];
    
    static $rules = [
		'descripcion_l' => 'required',
        'id_carrera'=>'required',
    ];

    public function protocolos(){
        return $this->hasMany(InvProtocolo::class, 'id_linea');
    }

    public function carrera(){
        return $this->belongsTo(GnralCarrera::class, 'id_carrera');
    }
    
}
