<?php

namespace App\Models\investigacion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvTipoInforme extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table="inv_tipo_informes";
    protected $primaryKey ='id_tipo_informe';
    protected $fillable=['descripcion'];
}
