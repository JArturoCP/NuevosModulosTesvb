<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvPregInforme extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_preg_informes";
    protected $primaryKey="id_pregunta";
    protected $fillable=["descripcion"];
}
