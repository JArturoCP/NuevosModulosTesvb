<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvEvidencia extends Model
{
    use HasFactory;
    use SoftDeletes;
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
