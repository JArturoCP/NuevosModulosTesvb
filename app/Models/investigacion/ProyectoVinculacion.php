<?php

namespace App\Models\Investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoVinculacion extends Model
{
    use HasFactory;
    protected $table="inv_proyectosvinculacion";
    protected $primaryKey="id_proyectov";
    protected $fillable=["desc_institucion","convenioo","terminos_convenio"];
}
