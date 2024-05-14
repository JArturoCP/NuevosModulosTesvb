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
        /*
        $meses = collect();
        $start_date = Carbon::parse("01-03-2023");
        $end_date = Carbon::parse("28-02-2025");
        $periodTwo = CarbonPeriod::create($start_date , $end_date);
        foreach ($periodTwo as $date)
        {
            $first = $date->copy();
            $first = ($first->firstOfMonth()->isweekDay()?$first:($first->addDay(1)->isweekDay()?$first:($first->addDay(1))));
            if(($first->format("d-m-Y")==$date->format("d-m-Y")))
                $meses->push( $date->format('F-Y'));
        }
*/
        $actividades = [];
        //dd($this->estado);
        if($this->estado == 14 || $this->estado == 15 )
            $numeroDeMeses = $this->f_inicio->diff($this->fecha_ampliacion);
        else
            $numeroDeMeses = $this->f_inicio->diff($this->f_fin);

        for ($i = 0; $i <= ($numeroDeMeses->m+($numeroDeMeses->y*12)); $i++) {
            //Regresa fecha proximo mes
            $fechaProximoMes = strtotime ('+'.$i.' month', strtotime($this->f_inicio));
            $mesEnEspanol = $meses[date('n', $fechaProximoMes)-1]."-".date('Y', $fechaProximoMes);
            $actividades_mes = $this->actividades()->whereMonth('f_final', date('m', $fechaProximoMes))
                ->whereYear("f_final", date("Y", $fechaProximoMes))->get();
            // Guarda actividades correspondientes al mes
            $actividades[$mesEnEspanol]['actividades'] = $actividades_mes;
            $actividades[$mesEnEspanol]['mes'] = $mesEnEspanol;
            $actividades[$mesEnEspanol]['numero_actividades'] = $actividades_mes->count();
            $actividades[$mesEnEspanol]['monto_total_solicitado'] =$actividades_mes->sum('monto_solicitado');
            $actividades[$mesEnEspanol]['codigo'] = $fechaProximoMes;

            $firstDay = Carbon::parse($fechaProximoMes)->firstOfMonth();
            $firstDay = ($firstDay->isweekDay()?$firstDay:($firstDay->addDay(1)->isweekDay()?$firstDay:$firstDay->addDay(1)));

            $lastDay = Carbon::parse($fechaProximoMes)->lastOfMonth();
            $lastDay = ($lastDay->isWeekday()?$lastDay:($lastDay->subDay(1)->isweekDay()?$lastDay:$lastDay->subDay(1)));
            $actividades[$mesEnEspanol]['f_inicio'] = $firstDay->format("Y-m-d");
            $actividades[$mesEnEspanol]['f_fin'] = $lastDay->format("Y-m-d");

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
