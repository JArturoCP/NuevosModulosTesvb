<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvValor extends Model
{
    use HasFactory;

    protected $table = 'inv_valores';
    
    protected $primaryKey = 'id_valor';
}
