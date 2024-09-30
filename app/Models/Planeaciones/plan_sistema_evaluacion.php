<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class plan_sistema_evaluacion extends Model
{
    use HasFactory;
    protected $fillable = [ 'id_unidad','id_encabezado', 'id_factor', 'ponderacion'];
    protected $primaryKey ='id_sistema_evaluacion';
    protected $table = 'plan_sistema_evaluacion';

    public static function getFactoresPonderacion($id_unidad, $eje,$encabezado)
    {
        return self::join('plan_factores', 'plan_sistema_evaluacion.id_factor','=','plan_factores.id_factor')
            ->where('plan_sistema_evaluacion.id_unidad',$id_unidad)
            ->where('plan_sistema_evaluacion.id_encabezado',$encabezado)
            ->where('plan_factores.id_eje',$eje)
            ->select('plan_sistema_evaluacion.id_factor','plan_sistema_evaluacion.ponderacion','plan_factores.desc_factor')
            ->get();
    }
    public function factor()
    {
        return $this->belongsTo(PlanFactores::class, 'id_factor');
    }

    public static function getFactoresPonderacionByEncabezadoYUnidad($id_encabezado, $id_unidad)
    {
        return self::join('plan_factores', 'plan_sistema_evaluacion.id_factor', '=', 'plan_factores.id_factor')
            ->join('plan_ejes', 'plan_factores.id_eje', '=', 'plan_ejes.id')
            ->where('plan_sistema_evaluacion.id_encabezado', $id_encabezado)
            ->where('plan_sistema_evaluacion.id_unidad', $id_unidad) // Filtra por la unidad específica
            ->select(
                'plan_sistema_evaluacion.id_unidad',
                'plan_factores.desc_factor',
                'plan_factores.id_factor',
                'plan_ejes.descripcion',
                'plan_sistema_evaluacion.ponderacion',
                'plan_factores.id_eje'
            )
            ->orderBy('plan_sistema_evaluacion.id_unidad')  // Ordena por unidad
            ->groupBy(
                'plan_sistema_evaluacion.id_unidad',
                'plan_factores.desc_factor',
                'plan_factores.id_factor',
                'plan_ejes.descripcion',
                'plan_sistema_evaluacion.ponderacion',
                'plan_factores.id_eje'
            )  // Agrupa por unidad y otros campos relevantes
            ->get();
    }






}

