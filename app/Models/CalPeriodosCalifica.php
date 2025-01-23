<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalPeriodosCalifica extends Model
{
    use HasFactory;

    protected $table = 'cal_periodos_califica';
    protected $primaryKey = 'id_periodo_cal';
    protected $fillable = [
        'fecha',
        'id_unidad',
        'id_periodos',
        'id_materia',
        'id_grupo',
        'evaluada',
        'acciones_preventivas',
    ];
}
