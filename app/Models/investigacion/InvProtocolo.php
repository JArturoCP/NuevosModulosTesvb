<?php

namespace App\Models\investigacion;

use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use Illuminate\Validation\Rule;


class InvProtocolo extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_protocolos";
    protected $primaryKey="id_protocolo";
    protected $fillable=['id_convocatoria', 'id_investigador','titulo','clave_registro','resumen','f_inicio','f_fin','id_linea','estado','solicitar_ampliacion','fecha_ampliacion','acuerdo'];

    protected $dates=['f_inicio','f_fin','fecha_ampliacion'];

    static $rules = [
		'titulo' => 'required ',
        // Titulo unico *|unique:inv_protocolos,titulo,NULL,id_protocolo,deleted_at,NULL
        'resumen'=>'required',
        'f_inicio'=>'required',
        'f_fin'=>'required | after:f_inicio',
        'id_linea'=>'required'
    ];
    public function actividades(){
        return $this->hasMany(InvActividad::class, 'id_protocolo');
    }

    public function productosEsperados()
    {
        return $this->belongsToMany(InvProductose::class, 'inv_protprod', 'id_protocolo', 'id_productoe')->withPivot('fecha', 'id_protprod','monto_solicitado');
    }

    public function linea(){
        return $this->belongsTo(InvLinea::class, 'id_linea');
    }

    public function investigadorColaborador()
    {
        return $this->hasMany(InvColaborador::class,'id_protocolo','id_protocolo');
    }
    public function investigadores()
    {

       return $this->belongsToMany(InvInvestigador::class, 'inv_colaboradores', 'id_protocolo', 'id_investigador')->whereNull('inv_colaboradores.deleted_at');
    }
    public function investigadorestudiante()
    {
        return $this->hasMany(InvEstudiante::class, 'id_protocolo','id_protocolo');
    }

    public function asignacionEvaluacion()
    {
       // return $this->id_protocolo;
        return $this->morphOne(InvAsignaeva::class, 'propietario');
    }
    public function getEvaluador(){
     return InvEvaluacion::where("id_protocolo",$this->id_protocolo)
         ->orderBy("fecha",'desc')
         ->first();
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

        // Verificación del estado para determinar la fecha final
        //dd($this->f_fin);
        if ($this->estado == 14 || $this->estado == 15) {
            $fechaFinProtocolo = $this->fecha_ampliacion;
        } else {
            $fechaFinProtocolo = $this->f_fin;
        }

        // Fecha de inicio del protocolo
        $fechaInicioProtocolo = $this->f_inicio;

        // Calcular el número total de meses (incluyendo el mes parcial final si aplica)
        $fechaInicio = Carbon::parse($fechaInicioProtocolo);
        $fechaFin = Carbon::parse($fechaFinProtocolo);

        $totalMeses = $fechaInicio->diffInMonths($fechaFin) + 2; // Se suma 1 para incluir el mes parcial final

        // Recorrer cada mes desde la fecha de inicio hasta la fecha de fin
        for ($i = 0; $i < $totalMeses; $i++) {
            // Obtener la fecha del próximo mes
            $fechaProximoMes = $fechaInicio->copy()->addMonths($i);
            $mesEnEspanol = $meses[$fechaProximoMes->month - 1] . "-" . $fechaProximoMes->year;


            // Obtener actividades correspondientes al mes
            $actividades_mes = $this->actividades()
                ->whereMonth('f_final', $fechaProximoMes->month)
                ->whereYear("f_final", $fechaProximoMes->year)
                ->get();

            // Información de actividades
            $actividades[$mesEnEspanol]['actividades'] = $actividades_mes;
            $actividades[$mesEnEspanol]['mes'] = $mesEnEspanol;
            $actividades[$mesEnEspanol]['numero_actividades'] = $actividades_mes->count();
            $actividades[$mesEnEspanol]['monto_total_solicitado'] = $actividades_mes->sum('monto_solicitado');
            $actividades[$mesEnEspanol]['codigo'] = $fechaProximoMes->timestamp;

            // Ajuste de fechas para el primer y último mes
            if ($i == 0) {
                // Primer mes: usar la fecha exacta de inicio del protocolo
                $firstDay = $fechaInicioProtocolo->format("Y-m-d");
            } else {
                // Otros meses: usar el primer día del mes
                $firstDay = $fechaProximoMes->copy()->firstOfMonth()->format("Y-m-d");
            }

            if ($i == ($totalMeses - 1)) {
                // Último mes: usar la fecha exacta de finalización del protocolo
                $lastDay = $fechaFinProtocolo->format("Y-m-d");
            } else {
                // Otros meses: usar el último día del mes
                $lastDay = $fechaProximoMes->copy()->lastOfMonth()->format("Y-m-d");
            }

            $actividades[$mesEnEspanol]['f_inicio'] = $firstDay;
            $actividades[$mesEnEspanol]['f_fin'] = $lastDay;

            if(!($actividades[$mesEnEspanol]['f_inicio'] <= $fechaFin)){
                unset($actividades[$mesEnEspanol]);

            }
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
    public static function showResultados(InvProtocolo $investigacion_g_protocolo)
    {
    //dd($investigacion_g_protocolo);
        $show_resultados = self::join('inv_evaluaciones', 'inv_protocolos.id_protocolo', 'inv_evaluaciones.id_protocolo')
            ->join('inv_aspeval', 'inv_evaluaciones.id_evaluacion','inv_aspeval.id_evaluacion')
            ->join('inv_aspectos', 'inv_aspeval.id_aspecto','=', 'inv_aspectos.id_aspecto')
            ->join('inv_valores', 'inv_aspeval.id_valor','=', 'inv_valores.id_valor')
            ->where('inv_protocolos.id_protocolo','=',$investigacion_g_protocolo->id_protocolo)
            ->select('inv_aspectos.descripcion_a','inv_valores.descripcion_v','inv_aspeval.comentario')
            ->get();


   // dd($show_resultados);
        return $show_resultados;
    }

    public static function showResultadoEvaluacion(InvProtocolo $investigacion_g_protocolo)
    {
        $show_resultados_e = self::join('inv_evaluaciones', 'inv_protocolos.id_protocolo', 'inv_evaluaciones.id_protocolo')
            ->join('inv_resultados','inv_evaluaciones.id_resultado','=','inv_resultados.id_resultado')
            ->where('inv_protocolos.id_protocolo','=',$investigacion_g_protocolo->id_protocolo)
            ->select('inv_resultados.descripcion_r','inv_evaluaciones.comentario')
            ->orderBy('inv_evaluaciones.id_evaluacion','desc')
            ->first();

        return $show_resultados_e;
    }


}
