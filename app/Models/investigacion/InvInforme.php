<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\investigacion\InvTipo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvInforme extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $primaryKey = "id_informe";
    protected $fillable = ['fecha_inicio','fecha_fin','id_tipo','descripcion'];
    //Para usar funcion formatLocalized() para fechas es necesaria agregar las fechas como protected
    protected $dates = ['fecha_inicio','fecha_fin'];

    public function informesProtocolos(){
        return $this->hasMany(InvInformesprot::class, 'id_informe');
    }

    public function tipo(){
        return $this->belongsTo(InvTipo::class, 'id_tipo');
    }

}
