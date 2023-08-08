<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GnralReticula extends Model
{
    use HasFactory;
    use HasFactory;

    protected $table = 'gnral_reticulas';
    protected $primaryKey = 'id_reticula';
    protected $fillable = ['clave', 'id_carrera'];

}
