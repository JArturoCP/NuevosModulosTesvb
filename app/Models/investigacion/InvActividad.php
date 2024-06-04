<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvActividad extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_actividades";
    protected $primaryKey="id_actividad";
    protected $fillable=['id_protocolo','descripcion','f_inicial','f_final','monto_solicitado','etiqueta','colaboracion'];

    static $rules = [
		'descripcion' =>  ['required'],
        'etiqueta' =>  ['required'],
        'f_inicial' =>  ['required', 'after_or_equal:fecha_inicio_protocolo', 'before_or_equal:fecha_fin_protocolo'],
        'f_final'=> ['required', 'after:f_inicial', 'after_or_equal:fecha_inicio_protocolo', 'before_or_equal:fecha_fin_protocolo'],
        'monto_solicitado' => [''],
        'colaboracion'=>['required'],
    ];

    static $rules2 = [
        'descripcion' =>  ['required'],
        'etiqueta' =>  ['required'],
        'f_inicial' => ['required','after_or_equal:fecha_fin_protocolo', 'before_or_equal:fecha_solicitud_protocolo'],
        'f_final' => ['required','after:f_inicial', 'after_or_equal:fecha_fin_protocolo', 'before_or_equal:fecha_solicitud_protocolo'],
        'monto_solicitado' => [''],
        'colaboracion'=>['required'],
    ];

    public function protocolo(){
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }

    public function informeProtocolo(){
       // dd($this->informe);
        return InvInformesprot::where('id_protocolo', $this->protocolo->id_protocolo)->where('id_informe',$this->informe->id_informe??0)->first();
    }
    public function documento()
    {
        return $this->morphOne(InvDocumento::class, 'propietario');

    }
}
