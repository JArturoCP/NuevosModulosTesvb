<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvEvaluacion extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_evaluaciones";
    protected $primaryKey="id_evaluacion";
    protected $fillable=["id_asignaeva","id_resultado","comentario","fecha","id_protocolo","id_comite"];

    public function resultado(){
        return $this->belongsTo(InvResultado::class, 'id_resultado');
    }

    public function asignacionEvaluacion()
    {
        return $this->belongsTo(InvAsignaeva::class, 'id_asignaeva');
    }
    public function getInvestigador(){
        return $this->hasOne(InvComite::class, 'id_comite','id_comite');

    }

    public function countProtocolos()
    {
        return $this->where('id_comite',$this->id_comite)->get()->count();

    }


}
