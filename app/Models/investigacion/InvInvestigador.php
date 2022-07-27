<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\general\GnralPeriodo;

class InvInvestigador extends Model
{
    use HasFactory;
    protected $table="inv_investigadores";
    protected $primaryKey="id_investigador";

    static $rules = [
		'id_periodo' => 'required',
        'id_usuario' => 'required',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario','id');
    }

    public function rol(){
        return $this->belongsTo(InvRol::class, 'id_rol');
    }

    public function protocolos()
    {
        return $this->belongsToMany(InvProtocolo::class, 'inv_protocolosinvs', 'id_investigador', 'id_protocolo');
    }

    public function asignacionEvaluacion()
    {
        return $this->hasMany(InvAsignaeva::class,'id_investigador', 'id_investigador');
    }

    public function periodo(){
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }

    public function responsableProtocolos(){
        return $this->hasMany(InvProtocolo::class, 'id_investigador');
    }
}
