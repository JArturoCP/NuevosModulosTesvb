<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvEvidencia extends Model
{
    use HasFactory;
    protected $table="inv_evidencias";
    protected $primaryKey = 'id_evidencia';
    protected $fillable = ['descripcion_ev', 'id_productose'];

    static $rules = [
		'descripcion_ev' => 'required',
    ];

    public function productosEsperado(){
        return $this->belongsTo(InvProductose::class, 'id_productose');
    }
}
