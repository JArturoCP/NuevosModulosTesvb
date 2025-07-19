<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan_ejes extends Model
{
    use HasFactory;

    static $rules = [
        'descripcion' => 'required',
    ];


    protected $fillable = ['id', 'descripcion'];
    protected $primaryKey = 'id';
    public $incrementing = false;

    public function getFactores($id_unidad, $id_temario, $grupo, $id_encabezado)
    {
        return Plan_factores::join('plan_prod_sesion', 'plan_factores.id_factor', '=', 'plan_prod_sesion.id_productos')
            ->join('plan_secuencia_didacticas', 'plan_prod_sesion.id_secuencia', '=', 'plan_secuencia_didacticas.id_secuencia')
            ->join('plan_encabezado', 'plan_secuencia_didacticas.id_encabezado', '=', 'plan_encabezado.id_encabezado')
            ->join('plan_temarios', 'plan_encabezado.id_temario', '=', 'plan_temarios.id_temario')
            ->join('plan_unidades', 'plan_prod_sesion.id_unidad', '=', 'plan_unidades.id_unidad')
            ->where('plan_factores.id_eje', $this->id)
            ->where('plan_unidades.id_unidad', $id_unidad)
            ->where('plan_temarios.id_temario', $id_temario)
            ->where('plan_encabezado.grupo', $grupo)
            ->where('plan_secuencia_didacticas.id_encabezado', $id_encabezado)
            ->select('plan_factores.id_factor', 'plan_factores.desc_factor')
            ->get()
            ->pluck('desc_factor', 'id_factor');

    }


    public function factores()
    {
        return $this->hasMany(Plan_factores::class, 'id_eje', 'id')->select("id_factor", "desc_factor", "id_eje");
    }


    public function getFactoresEjes($unidad,$eje,$ecabezado)
    {
        return plan_sistema_evaluacion::getFactoresPonderacion($unidad,$eje,$ecabezado);
    }

}
