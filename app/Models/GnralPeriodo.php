<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralPeriodo extends Model
{
    use HasFactory;

    protected $table = 'gnral_periodos';
    protected $primaryKey = 'id_periodo';
    protected $fillable = ['periodo', 'fecha_inicio', 'fecha_termino', 'ciclo',
        'year', 'siglas', 'estado'];
}
