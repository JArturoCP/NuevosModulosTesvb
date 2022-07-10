<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtocolo extends Model
{
    use HasFactory;
    protected $table="inv_protocolos";
    protected $primaryKey="id_protocolo";
    protected $fillable=['titulo','resumen','f_inicio','f_fin','id_linea','archivo_pdf','id_investigador','clave_registro'];

    public function actividades(){
        return $this->hasMany(InvActividad::class, 'id_protocolo');
    }

    public function productosEsperados()
    {
        return $this->belongsToMany(InvProductose::class, 'inv_protprod', 'id_protocolo', 'id_productoe')->withPivot('fecha');
    }

    public function linea(){
        return $this->belongsTo(InvLinea::class, 'id_linea');
    }

    public function investigadores()
    {
        return $this->belongsToMany(InvInvestigador::class, 'inv_protocolosinvs', 'id_protocolo', 'id_investigador');
    }

    //investigador responsable de protocolo
    public function investigador(){
        return $this->belongsTo(InvInvestigador::class, 'id_investigador');
    }

    public function asignacionEvaluacionInvestigadores()
    {
        return $this->belongsToMany(InvInvestigador::class, 'inv_asignaeva', 'id_protocolo', 'id_investigador');
    }

    public function evaluaciones(){
        return $this->hasMany(InvEvaluacion::class, 'id_evaluacion');
    }

    public function convocatoria(){
        return $this->belongsTo(InvConvocatoria::class, 'id_convocatoria');
    }
    

}
