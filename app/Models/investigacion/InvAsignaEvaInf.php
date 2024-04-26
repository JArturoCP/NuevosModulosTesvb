<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvAsignaEvaInf extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_asigna_eva_inf";
    protected $primaryKey="id_asigna_eval_inf";
    protected $fillable=["id_asigna_informes","id_pregunta","id_resultado","valor"];
}
