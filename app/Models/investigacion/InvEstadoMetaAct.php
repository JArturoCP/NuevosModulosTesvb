<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvEstadoMetaAct extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_estados_metas_act";
    protected $primaryKey="id_estado_meta_act";
    protected $fillable=["estado","descripcion_estado"];
}
