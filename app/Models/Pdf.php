<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pdf extends Model
{
    use HasFactory;


    //protected $fillable = ['id_materia', 'file_name', 'file_path'];
    protected $fillable = ['id_materia', 'file_name', 'file_path', 'id_estado', 'comentario', 'id_grupo','id_plan_encabezado'];
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia');
    }

    public function pdfs()
    {
        return $this->hasMany(Pdf::class, 'id_estado');
    }
}
