<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class gnral_analisis extends Model
{
    use HasFactory;
    use HasFactory;

    static $rules = [
        'num_estudiantes'=> 'required',
        'estudiantes_hombre' => 'required',
        'estudiantes_mujeres'=> 'required',
        'estudiantes_repeticion' => 'required',
        'estudiantes_especial'=> 'required',
        'estudiantes_discapacidad' => 'required',
        'tipo_discapacidad' => 'required',
        'resul_evaluacion_diag' => 'required',
    ];


    protected $fillable = ['id_analisis', 'num_estudiantes','estudiantes_hombre',
                            'estudiantes_mujeres','estudiantes_repeticion','estudiantes_especial'
                            ,'estudiantes_discapacidad','tipo_discapacidad','resul_evaluacion_diag'];
    protected $primaryKey = 'id_analisis';
    public $incrementing = false;
}
