<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\general\GnralPeriodo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvInvestigador extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_investigadores";
    protected $primaryKey="id_investigador";
    protected $fillable=["id_rol","id_periodo","id_usuario"];

    static $rules = [
		'id_periodo' => 'required',
        'id_usuario' => 'required',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario','id');
    }
    static function getInvestigadores(){
       return self::join('inv_protocolos','inv_protocolos.id_investigador', 'inv_investigadores.id_investigador')
            ->where('inv_protocolos.f_inicio','<=', date("Y-m-d"))
            ->where('inv_protocolos.f_fin','>=',date("Y-m-d"))
            ->select('inv_investigadores.id_investigador','inv_investigadores.id_usuario')
            ->distinct('inv_investigadores.id_investigador')
            ->get()->except(['deleted_at']);
    }
    public function responsable(){
        return $this;
    }

    public function protocolos()
    {
        return $this->belongsToMany(InvProtocolo::class, 'inv_protocolosinvs', 'id_investigador', 'id_protocolo');
    }

    public function asignacionEvaluacion()
    {
      return($this->hasMany(InvAsignaeva::class,'id_investigador', 'id_investigador'));
    }
    public function investigadorVigente(){
        return $this->join('inv_protocolos','inv_protocolos.id_investigador', 'inv_investigadores.id_investigador')->get();
    }
    public function periodo(){
        return $this->belongsTo(GnralPeriodo::class, 'id_periodo');
    }

    public function responsableProtocolos(){
        return $this->hasMany(InvProtocolo::class, 'id_investigador');
    }
}
