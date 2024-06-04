<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvProtprod extends Model
{
    use HasFactory;
    protected $table="inv_protprod";
    protected $primaryKey = 'id_protprod';
    protected $fillable=['id_productose', 'id_protocolo','fecha', 'id_productoe','monto_solicitado'];

    static $rules = [
        'id_protocolo'=> ['required'],
        'id_productose' => ['required'],
        'fecha'=> ['required', 'after_or_equal:Fecha_de_inicio', 'before_or_equal:Fecha_de_termino'],
    ];

    static $rules2 = [
        'id_protocolo'=> ['required'],
        'id_productose' => ['required'],
        'fecha'=> ['required', 'after_or_equal:Fecha_de_termino', 'before_or_equal:Fecha_ampliacion'],
    ];

    public function productose()
    {
        return $this->belongsTo(InvProductose::class);
    }

    public function protocolo()
    {
        return $this->belongsTo(InvProtocolo::class);
    }
}
