<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvRol extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_roles";
    protected $primaryKey ='id_rol';
    protected $fillable = ['descripcion_r'];

    static $rules = [
		'descripcion_r' => 'required',
    ];

    public function investigadores(){
        return $this->hasMany(InvInvestigador::class, 'id_rol');
    }
}
