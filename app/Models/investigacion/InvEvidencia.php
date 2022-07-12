<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvEvidencia extends Model
{
    use HasFactory;
    protected $table="inv_evidencias";
    protected $primaryKey = 'id_evidencia';

    public function productosEsperado(){
        return $this->belongsTo(InvProductose::class, 'id_productose');
    }
}
