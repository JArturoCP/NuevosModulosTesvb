<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvConvocatoria extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_convocatorias";
    protected $primaryKey="id_convocatoria";
    protected $dates = ['deleted_at'];  // Asegúrate de tener esta línea
    protected $fillable=['fecha_inicio','fecha_fin','observaciones','id_estado'];

    static $rules = [
        'observaciones' => 'required',
        'fecha_inicio' => 'required',
        'fecha_fin' => 'required',
        'id_estado' => 'required',
    ];

    public function protocolos()
    {
        return $this->hasMany(InvProtocolo::class, 'id_convocatoria', 'id_convocatoria');
    }
    public function estadoconv()
    {
        return $this->belongsTo(InvEstadoconv::class, 'id_estado');
        return $this->belongsTo(InvEstadoconv::class, 'id_estado', 'id_estado');
    }
    public function documento()
    {
        return $this->morphOne(InvDocumento::class, 'propietario');

    }


}
