<?php

namespace App\Models\investigacion;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvComite extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_comite";
    //id de colaboradores
    protected $primaryKey = 'id_comite';
    protected $fillable = ['id_investigador','vigencia_inicio','vigencia_fin'];

    static $rules = [
        'id_investigador'=>'required',
        'vigencia_inicio'=>'required',
        'vigencia_fin'=>'required',
    ];
    /*static $dato=[
        'id_valor'=>'required',
    ];*/
    public function datos()
    {
        //return $this->hasOne();
        return $this->hasOne(InvInvestigador::class, 'id_investigador','id_investigador');
    }
    public function investigador()
    {
        return $this->hasOne(InvInvestigador::class, 'id_investigador','id_investigador');
    }
    public function asignacionEvaluacion()
    {
        return($this->hasMany(InvAsignaeva::class,'id_investigador', 'id_investigador'));
    }

}
