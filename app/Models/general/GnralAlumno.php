<?php

namespace App\Models\general;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralAlumno extends Model
{
    use HasFactory;
    protected $table="gnral_alumnos";
    protected $primaryKey="id_alumno";

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function getnombreCompletoAttribute()
    {
        return $this->apaterno . " " . $this->amaterno . " " . $this->nombre;
    }
   
}
