<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvInforme extends Model
{
    use HasFactory;
    protected $primaryKey = "id_informe";
    protected $fillable = ['fecha_inicio','fecha_fin','descripcion'];
}
