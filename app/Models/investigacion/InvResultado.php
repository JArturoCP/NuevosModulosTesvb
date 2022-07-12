<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvResultado extends Model
{
    use HasFactory;
    protected $table="inv_resultados";
    protected $primaryKey = 'id_resultado';

    public function evaluaciones(){
        return $this->hasOne(InvEvaluacion::class, 'id_resultado');
    }
}
