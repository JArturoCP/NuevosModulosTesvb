<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvPeriodoEnvioInf extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_periodo_envio_inf";
    protected $primaryKey = 'id_periodo_envio_inf';
    protected $fillable=['fecha_inicio','fecha_fin','observacion'];

    protected $dates=['fecha_inicio','fecha_fin'];
}
