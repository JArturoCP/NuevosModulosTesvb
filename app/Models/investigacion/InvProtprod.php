<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvProtprod extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_protprod";
    protected $primaryKey = 'id_protprod';
    protected $fillable=['id_productoe', 'id_protocolo'];

    static $rules = [
		'id_productoe' => ['required'],
        'id_protocolo'=> ['required'],
        'fecha'=> ['required', 'after_or_equal:Fecha_de_inicio', 'before_or_equal:Fecha_de_termino'],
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
