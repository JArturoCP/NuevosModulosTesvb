<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralCargaAcademica extends Model
{
    use HasFactory;

    protected $table = 'eva_carga_academica';
    protected $fillable = ['id_alumno','id_periodo','id_materia','id_status_materia','id_tipo_curso','grupo'];
    protected $primaryKey = 'id_carga_academica';
}
