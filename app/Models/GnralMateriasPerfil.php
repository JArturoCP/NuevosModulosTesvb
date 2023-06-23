<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralMateriasPerfil extends Model
{
    protected $table = 'gnral_materias_perfiles';
    protected $primaryKey = 'id_materia_perfil';
    protected $fillable = ['id_personal','id_materia','mostrar'];
}
