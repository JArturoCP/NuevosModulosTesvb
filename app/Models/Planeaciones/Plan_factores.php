<?php

namespace App\Models\Planeaciones;

use DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class plan_factores extends Model
{
    use HasFactory;

    protected $table = 'plan_factores';
    protected $primaryKey = 'id_factor';
    protected $fillable = ['id_factor','desc_factor','id_eje'];

    public  function  getEjes()
    {
        return $this->hasOne(Plan_ejes::class,'id','id_eje');
    }

    public function eje()
    {
        return $this->belongsTo(PlanEjes::class, 'id_eje');
    }

    public function sistemaEvaluacion()
    {
        return $this->hasMany(PlanSistemaEvaluacion::class, 'id_factor');
    }

}
