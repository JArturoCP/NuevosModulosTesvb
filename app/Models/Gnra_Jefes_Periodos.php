<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gnra_Jefes_Periodos extends Model
{
    use HasFactory;

    protected $table = 'gnral_jefes_periodos';
    protected $primaryKey = 'id_jefe_periodos';
    protected $fillable = ['id_carrera','id_personal','tipo_cargo','id_periodo'];
}
