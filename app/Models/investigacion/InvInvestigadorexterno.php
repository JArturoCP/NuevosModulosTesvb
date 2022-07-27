<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvInvestigadorexterno extends Model
{
    use HasFactory;
    protected $table="inv_investigadoresexternos";
    protected $primaryKey="id_investigadorexterno";

    static $rules = [
		'nombre' => 'required',
        'tipo_usuario' => 'required',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }
}
