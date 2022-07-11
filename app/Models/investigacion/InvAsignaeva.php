<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvAsignaeva extends Model
{
    use HasFactory;
    protected $table="inv_asignaeva";
    protected $primaryKey="id_asignaeva";

    public function protocolo()
    {
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }
    public function investigador()
    {
        return $this->belongsTo(InvInvestigador::class, 'id_investigador');
    }

    public function protocolos(){
        return $this->hasMany(InvProtocolo::class, 'id_linea');
    }
    
}
