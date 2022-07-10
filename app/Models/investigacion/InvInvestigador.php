<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\general\User;
use App\Models\general\GnralPeriodo;

class InvInvestigador extends Model
{
    use HasFactory;
    protected $table="inv_investigadores";
    protected $primaryKey="id_investigador";

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function rol(){
        return $this->belongsTo(InvRol::class, 'id_rol');
    }

    public function protocolos()
    {
        return $this->belongsToMany(InvProtocolo::class, 'inv_protocolosinvs', 'id_investigador', 'id_protocolo');
    }

    public function protocolo(){
        return $this->hasOne(InvProtocolo::class, 'id_investigador');
    }

    public function asignacionEvaluacionProtocolos()
    {
        return $this->belongsToMany(InvProtocolo::class, 'inv_asignaeva', 'id_investigador', 'id_protocolo');
    }

    public function periodo(){
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }
}
