<?php

namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanProdSesion extends Model
{
    use HasFactory;

    protected $fillable = ['id_secuencia', 'id_productos'];
    protected $primaryKey = 'id_prod_sesion';
    protected $table = 'plan_prod_sesion';


    public function producto()
    {
        return $this->belongsTo(plan_factores::class, 'id_productos');
    }

    public function secuenciaDidactica()
    {
        return $this->belongsTo(PlanSecuenciaDidactica::class, 'id_secuencia');
    }
}
