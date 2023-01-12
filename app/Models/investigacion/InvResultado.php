<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvResultado extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_resultados";
    protected $primaryKey = 'id_resultado';
    protected $fillable = ['descripcion_r'];

    static $rules = [
		'descripcion_r' => 'required',
    ];

    public function evaluaciones(){
        return $this->hasOne(InvEvaluacion::class, 'id_resultado');
    }
}
