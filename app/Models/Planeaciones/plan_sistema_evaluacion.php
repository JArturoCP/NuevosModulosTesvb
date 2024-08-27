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
      //dd($eje);
        return self::join('plan_factores', 'plan_sistema_evaluacion.id_factor','=','plan_factores.id_factor')

            ->where('plan_sistema_evaluacion.id_unidad',$id_unidad)
            //->where('plan_sistema_evaluacion.grupo',$grupo)
            ->where('plan_sistema_evaluacion.id_encabezado',$encabezado)
            ->where('plan_factores.id_eje',$eje)
            ->select('plan_sistema_evaluacion.id_factor','plan_sistema_evaluacion.ponderacion','plan_factores.desc_factor')
            ->get();
    }
}

