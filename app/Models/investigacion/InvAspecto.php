<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvAspecto extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_aspecto';
    protected $fillable = ['descripcion_a'];

    static $rules = [
		'descripcion_a' => 'required',
    ];

    public function aspectosValores(){
      return $this->hasMany(InvAspeval::class, 'id_aspecto');
  }
}
