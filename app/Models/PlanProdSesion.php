<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanProdSesion extends Model
{
    use HasFactory;

    protected $fillable = ['id_secuencia', 'id_productos'];
    protected $primaryKey = 'id_prod_sesion';
    protected $table = 'plan_prod_sesion';

}
