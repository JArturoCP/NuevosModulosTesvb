<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralUnidadPersonal extends Model
{
    use HasFactory;
    protected $table="gnral_unidad_personal";
    protected $primaryKey="id_unidad_persona";

    public function personal(){
        return $this->belongsTo(GnralPersonal::class, 'id_personal');
    }
    public function administrativa(){
        return $this->belongsTo(GnralUnidadAdministrativa::class, 'id_unidad_admin');
    }

}
