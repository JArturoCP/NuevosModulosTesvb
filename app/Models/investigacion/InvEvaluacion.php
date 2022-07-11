<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvEvaluacion extends Model
{
    use HasFactory;

    protected $table="inv_evaluaciones";
    protected $primaryKey="id_evaluacion";

    public function resultado(){
        return $this->belongsTo(InvResultado::class, 'id_resultado');
    }

    public function protocolo(){
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }

    public function asignacionEvaluacion(){
        return $this->belongsTo(InvAsignaeva::class, 'id_asignaeva');
    }
}
