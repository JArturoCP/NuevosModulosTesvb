<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvCategoria extends Model
{
    use HasFactory;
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
