<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvAspecto extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $primaryKey = 'id_aspecto';
    protected $fillable = ['descripcion_a'];

    static $rules = [
		'descripcion_a' => 'required',
    ];

    public function aspectosValores(){
      return $this->hasMany(InvAspeval::class, 'id_aspecto');
  }
}
