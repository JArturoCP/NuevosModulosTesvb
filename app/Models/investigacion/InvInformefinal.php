<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvInformefinal extends Model
{
    use HasFactory;
    use SoftDeletes;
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
