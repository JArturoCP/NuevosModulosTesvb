<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvActividad extends Model
{
    use HasFactory;
    protected $table="inv_actividades";
    protected $primaryKey="id_actividad";
    protected $fillable=['id_protocolo','id_informe','descripcion','f_inicial','f_final','monto_solicitado'];

    static $rules = [
		'descripcion' =>  ['required'],
        'f_inicial' =>  ['required', 'after_or_equal:fecha_inicio_protocolo', 'before_or_equal:fecha_fin_protocolo'],
        'f_final'=> ['required', 'after:f_inicial', 'after_or_equal:fecha_inicio_protocolo', 'before_or_equal:fecha_fin_protocolo'],
        'monto_solicitado' => ['required'],
    ];

    public function protocolo(){
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }

    public function informe(){
        return $this->belongsTo(InvInforme::class, 'id_informe');
    }

    public function informeProtocolo(){
        return InvInformesprot::where('id_protocolo', $this->protocolo->id_protocolo)->where('id_informe',$this->informe->id_informe)->first();
    }
}
