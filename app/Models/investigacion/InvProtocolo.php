<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtocolo extends Model
{
    use HasFactory;
    protected $table="inv_protocolos";
    protected $primaryKey="id_protocolo";
    protected $fillable=['id_convocatoria', 'id_investigador','titulo','resumen','f_inicio','f_fin','id_linea'];

    protected $dates=['f_inicio','f_fin'];
    
    static $rules = [
		'titulo' => 'required',
        'resumen'=>'required',
        'f_inicio'=>'required',
        'f_fin'=>'required | after:f_inicio'
    ];
    public function actividades(){
        return $this->hasMany(InvActividad::class, 'id_protocolo');
    }

    public function productosEsperados()
    {
        return $this->belongsToMany(InvProductose::class, 'inv_protprod', 'id_protocolo', 'id_productoe')->withPivot('fecha', 'id_protprod');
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

    /**
     * Actividades clasificadas por mes 
     */ 
    public function getactividadesPorMesesAttribute()
    {
        $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");

        $actividades = [];
        $numeroDeMeses = $this->f_inicio->diff($this->f_fin);

        for ($i = 0; $i <= $numeroDeMeses->m; $i++) {
            //Regresa fecha proximo mes
            $fechaProximoMes = strtotime ('+'.$i.' month', strtotime($this->f_inicio));
            $mesEnEspañol = $meses[date('n', $fechaProximoMes)-1];

            $actividades_mes = $this->actividades()->whereMonth('f_final', date('m', $fechaProximoMes))->get();

            // Guarda actividades correspondientes al mes
            $actividades[$mesEnEspañol]['actividades'] = $actividades_mes;
            $actividades[$mesEnEspañol]['mes'] = $mesEnEspañol;
            $actividades[$mesEnEspañol]['numero_actividades'] = $actividades_mes->count();
            $actividades[$mesEnEspañol]['monto_total_solicitado'] =$actividades_mes->sum('monto_solicitado');
        }

        return $actividades;
    }

    /**
     * Registro de actividades clasificadas por mes completo 
     */ 
    public function getactividadesPorMesesRegistradasAttribute()
    {
        $actividadesPorMeses = $this->actividadesPorMeses;
        
        foreach ($actividadesPorMeses as $mes){
            if(count($mes['actividades']) == 0)
                return false;
        }

        return true;

    }

    public function getregistroCmpletoAttribute()
    {
        if($this->investigadores->count() != 0 && $this->documento->count() != 0 && $this->productosEsperados->count() != 0 && $this->actividades->count() != 0)
            return true;
        return false;
    }
}
