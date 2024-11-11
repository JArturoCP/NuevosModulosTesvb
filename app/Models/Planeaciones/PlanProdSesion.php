<?php
namespace App\Models\Planeaciones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanProdSesion extends Model
{
    use HasFactory;

    protected $fillable = ['id_secuencia', 'id_productos', 'id_unidad']; // Agregar id_unidad aquí
    protected $primaryKey = 'id_prod_sesion';
    protected $table = 'plan_prod_sesion';

    public function producto()
    {
        return $this->belongsTo(PlanFactores::class, 'id_productos', 'id_factor');
    }

    public function secuenciaDidactica()
    {
        return $this->belongsTo(PlanSecuenciaDidactica::class, 'id_secuencia');
    }

    public function factores()
    {
        return $this->hasMany(PlanFactores::class, 'id_factor', 'id_productos');
    }

    public function unidad()
    {
        return $this->belongsTo(PlanUnidade::class, 'id_unidad'); // Asegúrate de que el nombre del modelo sea correcto
    }
}
