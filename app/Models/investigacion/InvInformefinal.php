<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvInformefinal extends Model
{
    use HasFactory;
    protected $table="inv_informesfinales";
    protected $primaryKey = 'id_informefinal';

    public function asignacionEvaluacion()
    {
        return $this->morphOne(InvAsignaeva::class, 'propietario');
    }

    public function documento()
    {
        return $this->morphOne(InvDocumento::class, 'propietario');
    }

    public function protocolo(){
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }

}
