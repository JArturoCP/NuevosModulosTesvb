<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralHorarios extends Model
{
    use HasFactory;

    protected $table = 'gnral_horarios';
    protected $primaryKey = 'id_horario_profesor';
    protected $fillable = ['id_periodo_carrera', 'id_personal', 'aprobado'];
}
