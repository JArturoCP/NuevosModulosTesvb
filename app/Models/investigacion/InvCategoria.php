<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvCategoria extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_categorias";
    protected $primaryKey = 'id_categoria';
    protected $fillable = ['descripcion'];

    static $rules = [
		'descripcion' => 'required',
		'id_tipo' => 'required',
    ];

    public function tipo(){
        return $this->belongsTo(Invtipo::class, 'id_tipo');
    }
}
