<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvProyectoVinculacion extends Model
{
    use HasFactory;
    protected $table="Inv_proyectosvinculacion";
    protected $primaryKey="id_proyectov";
    protected $fillable=["desc_institucion","convenio","terminos_convenio"];
}
