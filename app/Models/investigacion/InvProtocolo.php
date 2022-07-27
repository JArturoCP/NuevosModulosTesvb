<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtocolo extends Model
{
    use HasFactory;
    protected $table="inv_protocolos";
    protected $primaryKey="id_protocolo";
    protected $fillable=['id_convocatoria', 'id_investigador','titulo','resumen','f_inicio','f_fin','id_linea','clave_registro'];
    
    static $rules = [
		'titulo' => 'required',
        'resumen'=>'required',
        'f_inicio'=>'required',
        'f_fin'=>'required',
        'clave_registro' => 'required'
    ];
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

    public function asignacionEvaluacion()
    {
        return $this->morphOne(InvAsignaeva::class, 'propietario');
    }

    public function convocatoria(){
        return $this->belongsTo(InvConvocatoria::class, 'id_convocatoria');
    }

    public function informeFinal(){
        return $this->hasOne(InvInformeFinal::class, 'id_protocolo');
    }

    public function documento()
    {
        return $this->morphOne(InvDocumento::class, 'propietario');
    }

    public function investigadorResponsable(){
        return $this->belongsTo(InvInvestigador::class, 'id_investigador');
    }

    public function investigadoresExternos(){
        return $this->hasMany(InvInvestigadorexterno::class, 'id_protocolo');
    }
}
