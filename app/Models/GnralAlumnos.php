<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralAlumnos extends Model
{
    use HasFactory;

    protected $table = 'gnral_alumnos';
    protected $fillable =['id_alumno','genero'];
    protected $primaryKey = 'id_alumno';
}
