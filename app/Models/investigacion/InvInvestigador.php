<?php

namespace App\Models\investigacion;

use App\Http\Controllers\Investigacion\InvHorasPropuestasController;
use App\Models\GnralHorarios;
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
        //back for harlock
       // return $this->belongsToMany(InvProtocolo::class, 'inv_protocolosinvs', 'id_investigador', 'id_protocolo');
        return $this->hasMany(InvProtocolo::class,  'id_investigador', 'id_investigador')->where("estado",5);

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
    public function getBackHour(){
        return InvHoraPropuesta::where("id_investigador",$this->id_investigador)
            ->where("id_periodo",(session()->get("id_periodo")-1))
            ->first();
    }
    public function getAssignedHour()
    {
        return GnralHorarios::join("gnral_personales","gnral_personales.id_personal","gnral_horarios.id_personal")
            ->join("users","users.id","gnral_personales.tipo_usuario")
            ->join("inv_investigadores","inv_investigadores.id_usuario","users.id")
            ->join("hrs_extra_clase","hrs_extra_clase.id_horario_profesor","gnral_horarios.id_horario_profesor")
            ->join("hrs_horario_extra_clase", "hrs_horario_extra_clase.id_extra_clase", "hrs_extra_clase.id_extra_clase")
            ->join("gnral_periodo_carreras","gnral_periodo_carreras.id_periodo_carrera","gnral_horarios.id_periodo_carrera")
            ->join("hrs_act_extra_clases","hrs_act_extra_clases.id_act_extra_clase","hrs_extra_clase.id_act_extra_clase")
            ->where("gnral_periodo_carreras.id_periodo",session()->get("id_periodo"))
            ->where("hrs_act_extra_clases.id_hrs_actividad_extra",20003)
            ->where("inv_investigadores.id_investigador",$this->id_investigador)
            ->count();
    }
    public function getHour(){
        return InvHoraPropuesta::where("id_investigador",$this->id_investigador)
            ->where("id_periodo",(session()->get("id_periodo")))
            ->first();
    }
}
