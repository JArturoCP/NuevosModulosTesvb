<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvSeguimientoAct extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_seguimiento_act";
    protected $primaryKey="id_seguimiento_act";
    protected $fillable=["id_informe","id_estado_meta_act","id_actividad","documento","cantidad_lograda","descripcion",'justificacion'];
}
