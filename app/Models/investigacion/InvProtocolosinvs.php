<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProtocolosinvs extends Model
{
    use HasFactory;
    protected $table="inv_protocolosinvs";
    protected $primaryKey = 'id_protocoloinv';
    protected $fillable = ['id_protocolo','id_investigador'];
    
    static $rules = [
		'id_protocolo' => 'required',
        'id_investigador'=>'required',
    ];
}
