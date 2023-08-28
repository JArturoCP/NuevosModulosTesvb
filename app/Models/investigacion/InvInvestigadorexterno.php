<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class  InvInvestigadorexterno extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_investigadoresexternos";
    protected $primaryKey="id_investigadorexterno";
    protected $fillable=['nombre','id_protocolo','id_proyectov'];

    static $rules = [
		'nombre' => 'required',
        'id_protocolo' => 'required',
    ];

    public function protocolo(){
        return $this->belongsTo(InvProtocolo::class, 'id_protocolo');
    }
}
