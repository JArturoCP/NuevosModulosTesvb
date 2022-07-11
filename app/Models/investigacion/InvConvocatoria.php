<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvConvocatoria extends Model
{
    use HasFactory;
    protected $table="inv_convocatorias";
    protected $primaryKey="id_convocatoria";
    protected $fillable=['fecha_inicio','fecha_fin','observaciones','archivo_pdf'];

    public function protocolos(){
        return $this->hasMany(InvProtocolo::class, 'id_convocatoria');
    }
}
