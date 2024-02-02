<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvAsignaInforme extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = "inv_asigna_informes";
    protected $primaryKey = 'id_asigna_informes';
    protected $fillable=['id_informe','id_comite','id_resultado','comentario'];
}
