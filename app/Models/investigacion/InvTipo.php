<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvTipo extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_tipos";
    protected $primaryKey = 'id_tipo';
    protected $fillable = ['descripcion'];

    static $rules = [
		'descripcion' => 'required',
    ];

    public function categorias(){
        return $this->hasMany(InvCategoria::class, 'id_tipo');
    }

    public function informes(){
        return $this->hasMany(InvInforme::class, 'id_tipo');
    }


}
