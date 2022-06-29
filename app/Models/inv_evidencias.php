<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class inv_evidencias extends Model
{
    use HasFactory;
    protected $table="inv_evidencias";
    protected $primaryKey = 'id_evidencia';
}
