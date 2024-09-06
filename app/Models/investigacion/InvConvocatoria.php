<?php

namespace App\Models\Investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvConvocatoria extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "inv_convocatorias";
    protected $primaryKey = "id_convocatoria";
    protected $fillable = ['fecha_inicio', 'fecha_fin', 'observaciones', 'id_estado'];

    // Agregar el campo para SoftDeletes
    protected $dates = ['deleted_at'];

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
    }

    public function documento()
    {
        return $this->morphOne(InvDocumento::class, 'propietario');
    }
}
