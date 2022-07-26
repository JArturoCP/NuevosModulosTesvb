<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvDocumento extends Model
{
    use HasFactory;
    protected $table="inv_documentos";
    protected $primaryKey="id_documento";
    protected $fillable = ['propietario_id','propietario_type','nombre','mime','size','extension','ruta'];

    static $rules = [
		'documento' => 'required',
    ];


    public function propietario()
    {
        return $this->morphTo();
    }
}
