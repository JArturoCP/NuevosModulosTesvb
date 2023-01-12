<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvAsignaeva extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_asignaeva";
    protected $primaryKey="id_asignaeva";
    protected $fillable = ['propietario_id','propietario_type', 'id_investigador'];

    public function investigador()
    {
        return $this->belongsTo(InvInvestigador::class, 'id_investigador');
    }

    public function propietario()
    {
        return $this->morphTo();
    }

    public function evaluacion(){
        return $this->hasOne(InvEvaluacion::class, 'id_asignaeva');
    }

}
