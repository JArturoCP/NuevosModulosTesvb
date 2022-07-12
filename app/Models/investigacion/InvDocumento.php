<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvDocumento extends Model
{
    use HasFactory;
    protected $table="inv_documentos";
    protected $primaryKey="documento_id";

    public function propietario()
    {
        return $this->morphTo();
    }
}
