<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvValor extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_valores";
    protected $primaryKey = 'id_valor';
    protected $fillable = ['descripcion_v'];

    static $rules = [
		  'descripcion_v' => 'required',
    ];

    public function aspectosValores(){
        return $this->hasMany(InvAspeval::class, 'id_valor');
    }
}
