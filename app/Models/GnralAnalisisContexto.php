<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralAnalisisContexto extends Model
{
    use HasFactory;

    static $rules = [
        'discapacidad_descripcion' => 'required',
    ];


    protected $fillable = ['id', 'id_materia','discapacidad_descripcion'];
    protected $primaryKey = 'id';
    public $incrementing = false;
}
