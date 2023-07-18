<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvInstituciones extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_instituciones";
    protected $primaryKey="id_institucion";
    protected $fillable=['desc_institucion'];

    static $rules = [
        'id_institucion' => 'required',
        'desc_institucion' => 'required',
    ];
}
