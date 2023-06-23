<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GnralAlumnos;
use App\Models\GnralCargaAcademica;
use App\Models\PlanControlAdmin;
use App\Models\PlanProyectoPractica;
use App\Models\PlanSecuenciaDidactica;
use App\Models\plan_sistema_evaluacion;

class GnralAnalisis extends Model
{
    use HasFactory;

    protected function datos_analisis($id_periodo,$id_materia)
    {

        $datos_analisis = GnralCargaAcademica::join('gnral_alumnos', 'eva_carga_academica.id_alumno', '=', 'gnral_alumnos.id_alumno')
            ->where('eva_carga_academica.id_periodo', $id_periodo)
            ->where('eva_carga_academica.id_status_materia', 1)
            ->where('eva_carga_academica.id_materia', $id_materia)
            ->where('eva_carga_academica.grupo', 1)
            ->selectRaw('COUNT(*) AS total_alumnos,
                        COUNT(CASE WHEN gnral_alumnos.genero = "M" THEN 1 END) AS estudiantes_hombres,
                        COUNT(CASE WHEN gnral_alumnos.genero = "F" THEN 1 END) AS estudiantes_mujeres,
                        COUNT(CASE WHEN eva_carga_academica.id_tipo_curso = 2 THEN 1 END) AS estudiantes_repeticion,
                        COUNT(CASE WHEN eva_carga_academica.id_tipo_curso = 3 THEN 1 END) AS estudiantes_especial')
            ->first();
        dd($datos_analisis);
        return $Datos_Analisis;



    }
}
