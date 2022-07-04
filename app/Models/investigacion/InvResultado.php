<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvResultado extends Model
{
    protected $table = 'inv_resultados';
    protected $primaryKey = 'id_resultado';
    use HasFactory;
}
