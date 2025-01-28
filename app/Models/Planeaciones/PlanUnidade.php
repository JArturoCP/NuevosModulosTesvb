<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanUnidade extends Model
{
    use HasFactory;

    static $rules = [
    ];
    protected $fillable = ['numero', 'nombre', 'id_temario', 'competencia'];
    protected $primaryKey = 'id_unidad';
    public $incrementing = false;

    protected function getAll()
    {
        return $this::join("plan_temarios", "plan_temarios.id_temario", "plan_unidades.id_temario")->paginate();
    }

    // EN PROCESO, AUN NO SABEMOS QUE HACE XD
    protected function porMat($id_temario)
    {
        $datos_materia = PlanUnidade::join("plan_temarios", "plan_temarios.id_temario", "plan_unidades.id_temario")
            ->where("plan_unidades.id_temario", $id_temario)
            ->get();
        return $datos_materia;
    }

    public function temario()
    {
        return $this->belongsTo(PlanTemario::class, 'id_temario');
    }

    public function producto()
    {
        return $this->hasOne(plan_factores::class, 'id_factor', 'id_unidad');
    }

    public function temarioU()
    {
        return $this->belongsTo(PlanTemario::class, 'id_temario');
    }

    public function subtemas()
    {
        return $this->hasMany(PlanSubtema::class, 'id_unidad');
    }

    public function sesiones()
    {
        return $this->hasMany(PlanSecuenciaDidactica::class, 'id_unidad');
    }
    public function controlAdmin()
    {
        return $this->hasOne(PlanControlAdmin::class, 'id_unidad', 'id_unidad');
    }

    public function eje()
    {
        return $this->belongsTo(Plan_ejes::class, 'id');
    }

    public function sesiones_con_subtemas()
    {
        return $this->hasMany(PlanSubtema::class, 'id_unidad', 'id_unidad');
    }

    public function sesiones_con_eventos()
    {
        return $this->hasMany(PlanEventos::class, 'id_unidad', 'id_unidad');
    }

    public function encabezado()
    {
        return $this->hasOne(PlanEncabezado::class, 'id_temario', 'id_temario');
    }


}
