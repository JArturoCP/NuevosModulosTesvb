<?php

namespace App\Models\investigacion;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class InvInstitucionesexternass extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_instituciones_externas";
    protected $primaryKey="id_institucion_externa";
    protected $fillable=['id_institucion','id_protocolo'];

    static $rules = [
        'id_institucion' => 'required',
        'id_protocolo' => 'required',
    ];

    public function protocolo(){
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }
    public function institucion(){
        return $this->belongsTo(InvInstituciones::class, 'id_institucion');
    }
    
}
