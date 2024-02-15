<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvSeguimientoMeta extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_seguimiento_metas";
    protected $primaryKey="id_seguimiento_metas";
    protected $fillable=["id_informe","id_protprod","documento","id_estado_meta_act","cantidad_lograda","justificacion"];

    public function documento()
    {
        return $this->morphOne(InvDocumento::class, 'propietario');

    }
}
