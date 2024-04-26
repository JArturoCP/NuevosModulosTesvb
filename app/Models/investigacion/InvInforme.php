<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvInforme extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_informes";
    protected $primaryKey = 'id_informe';
    protected $fillable=['id_protocolo','id_tipo_informe','periodo_inicio','periodo_fin','fecha_elaboracion','observaciones','id_periodo_envio_inf'];

    protected $dates=['periodo_inicio','periodo_fin'];

    // Relación con InvProtocolo
    public function protocolo()
    {
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }

    public function tipoInforme()
    {
        return $this->belongsTo(InvTipoInforme::class, 'id_tipo_informe');
    }

    public function asignacionInforme()
    {
        return $this->hasOne(InvAsignaInforme::class, 'id_informe');
    }


}
