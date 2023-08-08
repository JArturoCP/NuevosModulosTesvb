<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class InvAspeval extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_aspeval";
    protected $primaryKey="id_aspeval";
    protected $fillable=["id_aspecto","id_valor","comentario","id_evaluacion"];

    public function aspecto(){
        return $this->belongsTo(InvAspecto::class, 'id_aspecto');
    }

    public function valor(){
        return $this->belongsTo(InvValor::class, 'id_valor');
    }
    public function aspectosEvaluar()
    {
        return $this->belongsTo(InvAsignaeva::class, 'id_asignaeva');
    }

}
