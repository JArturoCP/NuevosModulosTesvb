<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvProductose extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_productose";
    protected $primaryKey = 'id_productose';
    protected $fillable = ['descripcion_pe','estado','fundamento'];

    public static $rules = [
        'descripcion_pe' => 'required',
        'fundamento' => "Reglamento de investigación en ciencia y tecnología del Tecnológico de estudios Superiores de Valle de Bravo, capítulo VIII Productos de la investigación"
    ];



    public function protocolos()
    {
        return $this->belongsToMany(InvProtocolo::class, 'inv_protprod', 'id_productoe', 'id_protocolo')->withPivot('fecha', 'id_protprod');
    }

    public function evidencias(){
        return $this->hasMany(InvEvidencia::class, 'id_productose');
    }
}
